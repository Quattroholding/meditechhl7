<?php

namespace App\Services\Patients;

use App\Models\Patient;
use App\Models\User;
use App\Models\UserLog;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PatientMergeService
{
    /**
     * Columnas de tablas que referencian `patients` (FK reales de la base de datos).
     *
     * @var array<int, array{table: string, column: string}>
     */
    public const PATIENT_REFERENCES = [
        ['table' => 'accounts', 'column' => 'patient_id'],
        ['table' => 'accounts_receivable', 'column' => 'patient_id'],
        ['table' => 'ai_usage_logs', 'column' => 'patient_id'],
        ['table' => 'appointment_waitlist_entries', 'column' => 'patient_id'],
        ['table' => 'appointments', 'column' => 'patient_id'],
        ['table' => 'authorization_codes', 'column' => 'patient_id'],
        ['table' => 'body_structures', 'column' => 'patient_id'],
        ['table' => 'charge_items', 'column' => 'patient_id'],
        ['table' => 'clinical_impressions', 'column' => 'patient_id'],
        ['table' => 'conditions', 'column' => 'patient_id'],
        ['table' => 'encounters', 'column' => 'patient_id'],
        ['table' => 'family_histories', 'column' => 'patient_id'],
        ['table' => 'history_downloads', 'column' => 'patient_id'],
        ['table' => 'immunizations', 'column' => 'patient_id'],
        ['table' => 'inventory_transactions', 'column' => 'patient_id'],
        ['table' => 'invoice_payments', 'column' => 'patient_id'],
        ['table' => 'invoices', 'column' => 'patient_id'],
        ['table' => 'invoices', 'column' => 'recipient_patient_id'],
        ['table' => 'media', 'column' => 'patient_id'],
        ['table' => 'medical_histories', 'column' => 'patient_id'],
        ['table' => 'medical_leaves', 'column' => 'patient_id'],
        ['table' => 'medication_requests', 'column' => 'patient_id'],
        ['table' => 'notes', 'column' => 'patient_id'],
        ['table' => 'observations', 'column' => 'patient_id'],
        ['table' => 'patient_access_logs', 'column' => 'patient_id'],
        ['table' => 'patient_category_assignments', 'column' => 'patient_id'],
        ['table' => 'patient_clients', 'column' => 'patient_id'],
        ['table' => 'patient_communications', 'column' => 'patient_id'],
        ['table' => 'patient_insurance_policies', 'column' => 'patient_id'],
        ['table' => 'patient_insurance_policies', 'column' => 'subscriber_patient_id'],
        ['table' => 'patient_practitioner_authorizations', 'column' => 'patient_id'],
        ['table' => 'patient_relationships', 'column' => 'patient_id'],
        ['table' => 'patient_relationships', 'column' => 'related_patient_id'],
        ['table' => 'payments', 'column' => 'patient_id'],
        ['table' => 'pediatric_growth_measurements', 'column' => 'patient_id'],
        ['table' => 'physical_exams', 'column' => 'patient_id'],
        ['table' => 'prescriptions', 'column' => 'patient_id'],
        ['table' => 'present_illnesses', 'column' => 'patient_id'],
        ['table' => 'procedures', 'column' => 'patient_id'],
        ['table' => 'referrals', 'column' => 'patient_id'],
        ['table' => 'service_request_results', 'column' => 'patient_id'],
        ['table' => 'service_requests', 'column' => 'patient_id'],
        ['table' => 'skin_lesions', 'column' => 'patient_id'],
        ['table' => 'social_histories', 'column' => 'patient_id'],
        ['table' => 'supply_deliveries', 'column' => 'patient_id'],
        ['table' => 'supply_requests', 'column' => 'patient_id'],
        ['table' => 'supply_returns', 'column' => 'patient_id'],
        ['table' => 'survey_responses', 'column' => 'patient_id'],
        ['table' => 'vital_signs', 'column' => 'patient_id'],
    ];

    /**
     * Tablas con índice único compuesto que incluye `patient_id`: tabla => columnas adicionales del índice.
     * Si el paciente válido ya tiene una fila con esas mismas columnas, la fila duplicada se descarta.
     *
     * @var array<string, array<int, string>>
     */
    public const UNIQUE_PER_PATIENT_KEYS = [
        'patient_category_assignments' => ['practitioner_id'],
        'patient_insurance_policies' => ['policy_number', 'insurance_company_id'],
        'patient_practitioner_authorizations' => ['practitioner_id'],
    ];

    /**
     * Fusiona el paciente duplicado dentro del paciente válido y hace soft delete del duplicado.
     *
     * @throws InvalidArgumentException Si los pacientes son el mismo o alguno está eliminado.
     */
    public function merge(Patient $primary, Patient $duplicate, User $actor): void
    {
        if ($primary->getKey() === $duplicate->getKey()) {
            throw new InvalidArgumentException('El paciente válido y el duplicado no pueden ser el mismo.');
        }

        if ($primary->trashed() || $duplicate->trashed()) {
            throw new InvalidArgumentException('Ninguno de los pacientes puede estar eliminado.');
        }

        DB::transaction(function () use ($primary, $duplicate, $actor): void {
            $primaryId = $primary->getKey();
            $duplicateId = $duplicate->getKey();
            $movedRows = [];

            foreach (self::UNIQUE_PER_PATIENT_KEYS as $table => $extraKeys) {
                $this->discardConflictingRows($table, $extraKeys, $primaryId, $duplicateId);
            }

            $this->discardRowsAlreadyLinkedToClient($primaryId, $duplicateId);

            foreach (self::PATIENT_REFERENCES as $reference) {
                $moved = DB::table($reference['table'])
                    ->where($reference['column'], $duplicateId)
                    ->update([$reference['column'] => $primaryId]);

                if ($moved > 0) {
                    $movedRows[] = "{$reference['table']}.{$reference['column']}={$moved}";
                }
            }

            DB::table('patient_relationships')
                ->where('patient_id', $primaryId)
                ->where('related_patient_id', $primaryId)
                ->delete();

            $this->transferUserAccount($primary, $duplicate);

            $originalIdentifier = $duplicate->identifier;
            $duplicate->identifier = $originalIdentifier !== null
                ? "MERGED-{$duplicateId}-{$originalIdentifier}"
                : null;
            $duplicate->saveQuietly();

            $duplicate->delete();

            UserLog::create([
                'user_id' => $actor->id,
                'user_name' => $actor->full_name,
                'tabla' => $duplicate->getTable(),
                'table_id' => $duplicateId,
                'action' => 'merge',
                'columna' => 'patient_id',
                'old_value' => (string) $duplicateId,
                'new_value' => (string) $primaryId,
                'observation' => sprintf(
                    'Paciente %d (identificador %s) fusionado en paciente %d. Registros movidos: %s',
                    $duplicateId,
                    $originalIdentifier ?? 'sin identificador',
                    $primaryId,
                    $movedRows === [] ? 'ninguno' : implode(', ', $movedRows)
                ),
            ]);
        });
    }

    /**
     * @param  array<int, string>  $extraKeys
     */
    private function discardConflictingRows(string $table, array $extraKeys, int $primaryId, int $duplicateId): void
    {
        $duplicateRows = DB::table($table)->where('patient_id', $duplicateId)->get();

        foreach ($duplicateRows as $row) {
            $conflictQuery = DB::table($table)->where('patient_id', $primaryId);

            foreach ($extraKeys as $key) {
                $conflictQuery->where($key, $row->{$key});
            }

            if ($conflictQuery->exists()) {
                DB::table($table)->where('id', $row->id)->delete();
            }
        }
    }

    private function discardRowsAlreadyLinkedToClient(int $primaryId, int $duplicateId): void
    {
        $primaryClientIds = DB::table('patient_clients')
            ->where('patient_id', $primaryId)
            ->pluck('client_id');

        DB::table('patient_clients')
            ->where('patient_id', $duplicateId)
            ->whereIn('client_id', $primaryClientIds)
            ->delete();
    }

    private function transferUserAccount(Patient $primary, Patient $duplicate): void
    {
        if ($primary->user_id === null && $duplicate->user_id !== null) {
            $primary->user_id = $duplicate->user_id;
            $primary->saveQuietly();

            $duplicate->user_id = null;
        }
    }
}
