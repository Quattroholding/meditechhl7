<?php

namespace App\Services\PatientCategorization;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\PatientCategory;
use App\Models\PatientCategoryAssignment;
use App\Models\Practitioner;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Clasifica pacientes de un doctor según lo facturado en la clínica durante una ventana móvil.
 */
class PatientCategorizationService
{
    public const WINDOW_MONTHS = 12;

    /**
     * Estados de factura que no cuentan como gasto.
     *
     * @var list<string>
     */
    private const EXCLUDED_INVOICE_STATUSES = ['draft', 'cancelled', 'entered-in-error'];

    /**
     * Recalcula el gasto y la categoría de todos los pacientes del doctor en la clínica.
     * Las asignaciones manuales conservan su categoría; solo se actualiza su gasto.
     *
     * @return int Número de pacientes procesados.
     */
    public function recalculateForPractitioner(Client $client, Practitioner $practitioner): int
    {
        $categories = PatientCategory::query()
            ->where('client_id', $client->id)
            ->where('practitioner_id', $practitioner->id)
            ->active()
            ->orderByDesc('min_amount')
            ->orderBy('position')
            ->get();

        $spendByPatient = $this->spendByPatient($client);
        $patientIds = $this->patientIdsForPractitioner($client, $practitioner);
        $manualPatientIds = PatientCategoryAssignment::query()
            ->where('practitioner_id', $practitioner->id)
            ->where('is_manual', true)
            ->pluck('patient_id')
            ->flip();

        $now = now();

        foreach ($patientIds->chunk(500) as $chunk) {
            $automaticRows = [];
            $manualRows = [];

            foreach ($chunk as $patientId) {
                $totalSpent = round((float) ($spendByPatient[$patientId] ?? 0), 2);
                $row = [
                    'client_id' => $client->id,
                    'practitioner_id' => $practitioner->id,
                    'patient_id' => $patientId,
                    'patient_category_id' => $this->categoryForAmount($categories, $totalSpent)?->id,
                    'total_spent' => $totalSpent,
                    'is_manual' => false,
                    'manual_reason' => null,
                    'calculated_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if ($manualPatientIds->has($patientId)) {
                    $manualRows[] = [...$row, 'is_manual' => true, 'patient_category_id' => null];
                } else {
                    $automaticRows[] = $row;
                }
            }

            if ($automaticRows !== []) {
                PatientCategoryAssignment::query()->upsert(
                    $automaticRows,
                    ['practitioner_id', 'patient_id'],
                    ['client_id', 'patient_category_id', 'total_spent', 'is_manual', 'manual_reason', 'calculated_at', 'updated_at'],
                );
            }

            if ($manualRows !== []) {
                PatientCategoryAssignment::query()->upsert(
                    $manualRows,
                    ['practitioner_id', 'patient_id'],
                    ['total_spent', 'calculated_at', 'updated_at'],
                );
            }
        }

        return $patientIds->count();
    }

    /**
     * Fija una categoría manualmente para un paciente (o la quita si es null).
     */
    public function setManualCategory(
        Client $client,
        Practitioner $practitioner,
        Patient $patient,
        ?PatientCategory $category,
        string $reason,
    ): PatientCategoryAssignment {
        $totalSpent = (float) ($this->spendByPatient($client, $patient->id)[$patient->id] ?? 0);

        return PatientCategoryAssignment::query()->updateOrCreate(
            ['practitioner_id' => $practitioner->id, 'patient_id' => $patient->id],
            [
                'client_id' => $client->id,
                'patient_category_id' => $category?->id,
                'total_spent' => round($totalSpent, 2),
                'is_manual' => true,
                'manual_reason' => $reason,
                'calculated_at' => now(),
            ],
        );
    }

    /**
     * Quita el ajuste manual y devuelve el paciente a la clasificación automática.
     */
    public function clearManualCategory(Client $client, Practitioner $practitioner, Patient $patient): void
    {
        PatientCategoryAssignment::query()
            ->where('practitioner_id', $practitioner->id)
            ->where('patient_id', $patient->id)
            ->update(['is_manual' => false, 'manual_reason' => null]);

        $this->recalculateForPractitioner($client, $practitioner);
    }

    /**
     * Gasto por paciente dentro de la ventana, considerando todas las facturas de la clínica.
     *
     * @return Collection<int, float> Clave: patient_id.
     */
    public function spendByPatient(Client $client, ?int $patientId = null): Collection
    {
        return Invoice::query()
            ->withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->whereNotNull('patient_id')
            ->whereNotIn('status', self::EXCLUDED_INVOICE_STATUSES)
            ->where('payment_status', '!=', 'cancelled')
            ->where('date', '>=', $this->windowStart()->toDateString())
            ->when($patientId, fn ($query) => $query->where('patient_id', $patientId))
            ->groupBy('patient_id')
            ->selectRaw('patient_id, SUM(total_amount) as total_spent')
            ->pluck('total_spent', 'patient_id')
            ->map(fn ($total) => (float) $total);
    }

    /**
     * Pacientes de la clínica con citas, encuentros o autorización explícita del doctor.
     *
     * @return Collection<int, int>
     */
    public function patientIdsForPractitioner(Client $client, Practitioner $practitioner): Collection
    {
        return Patient::query()
            ->withoutGlobalScopes()
            ->whereHas('clients', fn ($query) => $query->where('clients.id', $client->id))
            ->where(function ($query) use ($practitioner) {
                $query->whereHas('appointments', fn ($q) => $q->where('practitioner_id', $practitioner->id))
                    ->orWhereHas('encounters', fn ($q) => $q->where('practitioner_id', $practitioner->id))
                    ->orWhereHas('practitionerAuthorizations', fn ($q) => $q->where('practitioner_id', $practitioner->id));
            })
            ->pluck('patients.id');
    }

    /**
     * Inicio de la ventana móvil de gasto.
     */
    public function windowStart(): Carbon
    {
        return now()->subMonths(self::WINDOW_MONTHS)->startOfDay();
    }

    /**
     * Categoría con mayor mínimo que cumple el gasto; a igual mínimo gana la de menor posición.
     *
     * @param  Collection<int, PatientCategory>  $categories  Ordenadas por min_amount desc y position asc.
     */
    private function categoryForAmount(Collection $categories, float $amount): ?PatientCategory
    {
        return $categories->first(fn (PatientCategory $category) => $category->matchesAmount($amount));
    }
}
