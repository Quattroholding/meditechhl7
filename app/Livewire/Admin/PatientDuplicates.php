<?php

namespace App\Livewire\Admin;

use App\Models\Patient;
use App\Services\Patients\PatientDuplicateFinder;
use App\Services\Patients\PatientMergeService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Livewire\Component;

class PatientDuplicates extends Component
{
    /** @var array<string, int> Id de grupo => id del paciente válido elegido */
    public array $primarySelections = [];

    public function mount(): void
    {
        $this->ensureAdmin();
    }

    public function mergeGroup(string $groupId, PatientDuplicateFinder $finder, PatientMergeService $mergeService): void
    {
        $this->ensureAdmin();

        $group = $this->findGroup($groupId, $finder);

        if ($group === null) {
            session()->flash('error', 'El grupo de duplicados ya no existe. Actualice la página.');

            return;
        }

        $primaryId = $this->primarySelections[$groupId] ?? null;
        $primary = $group->firstWhere('id', $primaryId);

        if ($primary === null) {
            session()->flash('error', 'Seleccione el paciente válido antes de fusionar.');

            return;
        }

        try {
            DB::transaction(function () use ($group, $primary, $mergeService): void {
                $group
                    ->reject(fn (Patient $patient): bool => $patient->is($primary))
                    ->each(fn (Patient $duplicate) => $mergeService->merge($primary, $duplicate, auth()->user()));
            });
        } catch (InvalidArgumentException $exception) {
            session()->flash('error', $exception->getMessage());

            return;
        }

        unset($this->primarySelections[$groupId]);
        session()->flash('status', 'Pacientes fusionados en '.$primary->name.' (ID '.$primary->id.').');
    }

    public function render(PatientDuplicateFinder $finder)
    {
        $this->ensureAdmin();

        $groups = $finder->findGroups()->mapWithKeys(
            fn (Collection $group, string $key): array => [md5($key) => $group]
        );

        return view('livewire.admin.patient-duplicates', [
            'groups' => $groups,
        ]);
    }

    private function findGroup(string $groupId, PatientDuplicateFinder $finder): ?Collection
    {
        return $finder->findGroups()
            ->first(fn (Collection $group, string $key): bool => md5($key) === $groupId);
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->hasRole('admin'), 403);
    }
}
