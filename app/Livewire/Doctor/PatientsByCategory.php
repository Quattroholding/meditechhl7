<?php

namespace App\Livewire\Doctor;

use App\Models\PatientCategory;
use App\Models\PatientCategoryAssignment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Distribución de pacientes del doctor por categoría de gasto.
 * Solo está disponible si el doctor tiene categorías activas.
 */
class PatientsByCategory extends Component
{
    public $order;

    public bool $isLoading = true;

    /**
     * Indica si el widget debe mostrarse para el usuario (tiene categorías activas).
     */
    public static function isAvailableFor(User $user): bool
    {
        $practitionerId = $user->practitioner?->id;
        $client = $user->getCurrentClient();

        if (! $practitionerId || ! $client) {
            return false;
        }

        return PatientCategory::query()
            ->where('client_id', $client->id)
            ->where('practitioner_id', $practitionerId)
            ->active()
            ->exists();
    }

    public function loadData(): void
    {
        $distribution = $this->distribution();
        $this->isLoading = false;

        $this->dispatch('loadCategoryGraph', [
            'labels' => $distribution['labels'],
            'counts' => $distribution['counts'],
            'colors' => $distribution['colors'],
        ]);
    }

    /**
     * @return array{labels: list<string>, counts: list<int>, colors: list<string>}
     */
    public function distribution(): array
    {
        $user = auth()->user();
        $practitionerId = $user?->practitioner?->id;
        $client = $user?->getCurrentClient();

        if (! $practitionerId || ! $client) {
            return ['labels' => [], 'counts' => [], 'colors' => []];
        }

        $categories = PatientCategory::query()
            ->where('client_id', $client->id)
            ->where('practitioner_id', $practitionerId)
            ->active()
            ->orderBy('position')
            ->orderBy('min_amount')
            ->get(['id', 'name', 'color']);

        $countsByCategory = PatientCategoryAssignment::query()
            ->where('client_id', $client->id)
            ->where('practitioner_id', $practitionerId)
            ->whereIn('patient_category_id', $categories->pluck('id'))
            ->selectRaw('patient_category_id, COUNT(*) as total')
            ->groupBy('patient_category_id')
            ->pluck('total', 'patient_category_id');

        $withoutCategory = PatientCategoryAssignment::query()
            ->where('client_id', $client->id)
            ->where('practitioner_id', $practitionerId)
            ->where(function ($query) use ($categories) {
                $query->whereNull('patient_category_id')
                    ->orWhereNotIn('patient_category_id', $categories->pluck('id'));
            })
            ->count();

        $labels = [];
        $counts = [];
        $colors = [];

        foreach ($categories as $category) {
            $labels[] = $category->name;
            $counts[] = (int) ($countsByCategory[$category->id] ?? 0);
            $colors[] = $category->color ?? '#6c757d';
        }

        if ($withoutCategory > 0) {
            $labels[] = 'Sin categoría';
            $counts[] = $withoutCategory;
            $colors[] = '#CED4DA';
        }

        return ['labels' => $labels, 'counts' => $counts, 'colors' => $colors];
    }

    public function render(): View
    {
        return view('livewire.doctor.patients-by-category');
    }
}
