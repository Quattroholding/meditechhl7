<?php

namespace App\Livewire\Settings;

use App\Models\Client;
use App\Models\Patient;
use App\Models\PatientCategory;
use App\Models\PatientCategoryAssignment;
use App\Models\Practitioner;
use App\Services\PatientCategorization\PatientCategorizationService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class PatientCategorySettings extends Component
{
    use WithPagination;

    public ?int $editingCategoryId = null;

    public string $name = '';

    public string $color = '#0d6efd';

    public string $minAmount = '0';

    public ?string $maxAmount = null;

    public string $benefitDescription = '';

    public bool $isActive = true;

    public string $search = '';

    public ?int $manualPatientId = null;

    public ?int $manualCategoryId = null;

    public string $manualReason = '';

    public function mount(): void
    {
        $this->resolveContext();
    }

    public function saveCategory(PatientCategorizationService $service): void
    {
        [$client, $practitioner] = $this->resolveContext();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'minAmount' => ['required', 'numeric', 'min:0'],
            'maxAmount' => ['nullable', 'numeric', 'gt:minAmount'],
            'benefitDescription' => ['nullable', 'string', 'max:1000'],
            'isActive' => ['boolean'],
        ]);

        $min = (float) $validated['minAmount'];
        $max = $validated['maxAmount'] !== null && $validated['maxAmount'] !== '' ? (float) $validated['maxAmount'] : null;

        if ($this->overlapsExistingCategory($client, $practitioner, $min, $max)) {
            $this->addError('minAmount', 'El rango se solapa con otra categoría activa de su lista.');

            return;
        }

        PatientCategory::query()->updateOrCreate(
            ['id' => $this->editingCategoryId, 'client_id' => $client->id, 'practitioner_id' => $practitioner->id],
            [
                'name' => $validated['name'],
                'color' => $validated['color'] ?: null,
                'min_amount' => $min,
                'max_amount' => $max,
                'benefit_description' => $validated['benefitDescription'] ?: null,
                'is_active' => $validated['isActive'],
                'position' => $this->editingCategoryId
                    ? PatientCategory::query()->whereKey($this->editingCategoryId)->value('position')
                    : (int) PatientCategory::query()->where('practitioner_id', $practitioner->id)->max('position') + 1,
            ],
        );

        $service->recalculateForPractitioner($client, $practitioner);
        $this->resetCategoryForm();
        $this->dispatch('success', 'Categoría guardada y pacientes recalculados.');
    }

    public function editCategory(int $categoryId): void
    {
        $category = $this->ownedCategory($categoryId);

        $this->editingCategoryId = $category->id;
        $this->name = $category->name;
        $this->color = $category->color ?? '#0d6efd';
        $this->minAmount = (string) $category->min_amount;
        $this->maxAmount = $category->max_amount !== null ? (string) $category->max_amount : null;
        $this->benefitDescription = $category->benefit_description ?? '';
        $this->isActive = $category->is_active;
    }

    public function resetCategoryForm(): void
    {
        $this->reset(['editingCategoryId', 'name', 'maxAmount', 'benefitDescription']);
        $this->color = '#0d6efd';
        $this->minAmount = '0';
        $this->isActive = true;
        $this->resetErrorBag();
    }

    public function deleteCategory(PatientCategorizationService $service, int $categoryId): void
    {
        [$client, $practitioner] = $this->resolveContext();

        $this->ownedCategory($categoryId)->delete();
        $service->recalculateForPractitioner($client, $practitioner);

        if ($this->editingCategoryId === $categoryId) {
            $this->resetCategoryForm();
        }

        $this->dispatch('success', 'Categoría eliminada.');
    }

    public function recalculate(PatientCategorizationService $service): void
    {
        [$client, $practitioner] = $this->resolveContext();

        $processed = $service->recalculateForPractitioner($client, $practitioner);
        $this->dispatch('success', "Recálculo completado: {$processed} pacientes.");
    }

    public function openManual(int $patientId): void
    {
        $this->resolveContext();

        $assignment = $this->assignmentFor($patientId);

        $this->manualPatientId = $patientId;
        $this->manualCategoryId = $assignment?->patient_category_id;
        $this->manualReason = $assignment?->is_manual ? (string) $assignment->manual_reason : '';
        $this->resetErrorBag();
    }

    public function saveManual(PatientCategorizationService $service): void
    {
        [$client, $practitioner] = $this->resolveContext();

        $this->validate([
            'manualCategoryId' => ['nullable', 'integer'],
            'manualReason' => ['required', 'string', 'max:255'],
        ]);

        $patient = Patient::query()->withoutGlobalScopes()->findOrFail($this->manualPatientId);
        $category = $this->manualCategoryId
            ? $this->ownedCategory($this->manualCategoryId)
            : null;

        $service->setManualCategory($client, $practitioner, $patient, $category, $this->manualReason);

        $this->closeManual();
        $this->dispatch('success', 'Categoría manual asignada.');
    }

    public function clearManual(PatientCategorizationService $service, int $patientId): void
    {
        [$client, $practitioner] = $this->resolveContext();

        $patient = Patient::query()->withoutGlobalScopes()->findOrFail($patientId);
        $service->clearManualCategory($client, $practitioner, $patient);

        $this->dispatch('success', 'Se restauró la categoría automática.');
    }

    public function closeManual(): void
    {
        $this->reset(['manualPatientId', 'manualCategoryId', 'manualReason']);
        $this->resetErrorBag();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function categories(): Collection
    {
        [$client, $practitioner] = $this->resolveContext();

        return PatientCategory::query()
            ->where('client_id', $client->id)
            ->where('practitioner_id', $practitioner->id)
            ->orderBy('position')
            ->orderBy('min_amount')
            ->get();
    }

    public function render(): View
    {
        [$client, $practitioner] = $this->resolveContext();

        $assignments = PatientCategoryAssignment::query()
            ->with(['patient:id,name,identifier', 'category:id,name,color'])
            ->where('client_id', $client->id)
            ->where('practitioner_id', $practitioner->id)
            ->when($this->search, function (Builder $query) {
                $query->whereHas('patient', fn (Builder $q) => $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('identifier', 'like', '%'.$this->search.'%'));
            })
            ->orderByDesc('total_spent')
            ->paginate(15);

        return view('livewire.settings.patient-category-settings', [
            'assignments' => $assignments,
            'windowMonths' => PatientCategorizationService::WINDOW_MONTHS,
        ]);
    }

    /**
     * @return array{0: Client, 1: Practitioner}
     */
    private function resolveContext(): array
    {
        $user = auth()->user();
        $client = $user?->getCurrentClient();
        $practitioner = $user?->practitioner;

        if (! $client || ! $practitioner) {
            abort(403, 'Solo los doctores con un cliente asociado pueden configurar categorías de pacientes.');
        }

        return [$client, $practitioner];
    }

    private function ownedCategory(int $categoryId): PatientCategory
    {
        [$client, $practitioner] = $this->resolveContext();

        return PatientCategory::query()
            ->where('client_id', $client->id)
            ->where('practitioner_id', $practitioner->id)
            ->findOrFail($categoryId);
    }

    private function assignmentFor(int $patientId): ?PatientCategoryAssignment
    {
        [, $practitioner] = $this->resolveContext();

        return PatientCategoryAssignment::query()
            ->where('practitioner_id', $practitioner->id)
            ->where('patient_id', $patientId)
            ->first();
    }

    private function overlapsExistingCategory(Client $client, Practitioner $practitioner, float $min, ?float $max): bool
    {
        return PatientCategory::query()
            ->where('client_id', $client->id)
            ->where('practitioner_id', $practitioner->id)
            ->active()
            ->when($this->editingCategoryId, fn (Builder $query) => $query->whereKeyNot($this->editingCategoryId))
            ->when($max !== null, fn (Builder $query) => $query->where('min_amount', '<=', $max))
            ->where(fn (Builder $query) => $query->whereNull('max_amount')->orWhere('max_amount', '>=', $min))
            ->exists();
    }
}
