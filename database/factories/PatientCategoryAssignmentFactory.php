<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Patient;
use App\Models\PatientCategory;
use App\Models\PatientCategoryAssignment;
use App\Models\Practitioner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PatientCategoryAssignment>
 */
class PatientCategoryAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'practitioner_id' => Practitioner::factory(),
            'patient_id' => Patient::factory(),
            'patient_category_id' => null,
            'total_spent' => fake()->randomFloat(2, 0, 10000),
            'is_manual' => false,
            'manual_reason' => null,
            'calculated_at' => now(),
        ];
    }

    /**
     * Asignación manual con motivo.
     */
    public function manual(string $reason = 'Ajuste manual'): static
    {
        return $this->state(fn (array $attributes) => [
            'is_manual' => true,
            'manual_reason' => $reason,
        ]);
    }

    /**
     * Asignación vinculada a una categoría existente.
     */
    public function forCategory(PatientCategory $category): static
    {
        return $this->state(fn (array $attributes) => [
            'client_id' => $category->client_id,
            'practitioner_id' => $category->practitioner_id,
            'patient_category_id' => $category->id,
        ]);
    }
}
