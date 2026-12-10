<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\PatientCategory;
use App\Models\Practitioner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PatientCategory>
 */
class PatientCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $min = fake()->numberBetween(0, 5000);

        return [
            'client_id' => Client::factory(),
            'practitioner_id' => Practitioner::factory(),
            'name' => fake()->unique()->word(),
            'color' => fake()->hexColor(),
            'min_amount' => $min,
            'max_amount' => $min + fake()->numberBetween(100, 5000),
            'position' => 0,
            'benefit_description' => fake()->sentence(),
            'is_active' => true,
        ];
    }

    /**
     * Categoría sin límite superior.
     */
    public function unbounded(): static
    {
        return $this->state(fn (array $attributes) => ['max_amount' => null]);
    }

    /**
     * Categoría inactiva.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }
}
