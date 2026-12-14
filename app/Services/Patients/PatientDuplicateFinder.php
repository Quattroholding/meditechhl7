<?php

namespace App\Services\Patients;

use App\Models\Patient;
use Illuminate\Support\Collection;

class PatientDuplicateFinder
{
    /**
     * Agrupa pacientes activos con el mismo nombre (sin distinguir mayúsculas ni espacios extra) y la misma fecha de nacimiento.
     *
     * @return Collection<string, Collection<int, Patient>> Clave: nombre normalizado y fecha de nacimiento
     */
    public function findGroups(): Collection
    {
        return Patient::query()
            ->whereNotNull('name')
            ->whereNotNull('birth_date')
            ->withCount(['appointments', 'encounters'])
            ->orderBy('id')
            ->get()
            ->groupBy(fn (Patient $patient): string => $this->groupKey($patient))
            ->filter(fn (Collection $group): bool => $group->count() > 1);
    }

    public function groupKey(Patient $patient): string
    {
        $normalizedName = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) $patient->name)));

        return $normalizedName.'|'.$patient->getRawOriginal('birth_date');
    }
}
