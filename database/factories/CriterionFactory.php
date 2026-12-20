<?php

namespace Database\Factories;

use App\Enums\CriterionType;
use App\Models\Criterion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Criterion>
 */
class CriterionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'C'.fake()->unique()->numberBetween(1, 99),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'type' => CriterionType::Benefit,
            'data_source' => 'SAP',
            'field_key' => fake()->unique()->slug(2, '_'),
            'weight' => 20,
            'sort_order' => 1,
        ];
    }
}
