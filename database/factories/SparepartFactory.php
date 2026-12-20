<?php

namespace Database\Factories;

use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sparepart>
 */
class SparepartFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $rop = fake()->numberBetween(4, 20);
        $stock = fake()->numberBetween(0, max(0, $rop - 1));

        return [
            'material_number' => (string) fake()->unique()->numberBetween(10000000, 19999999),
            'description' => fake()->words(3, true),
            'current_stock' => $stock,
            'rop' => $rop,
            'lead_time_days' => fake()->numberBetween(5, 60),
            'annual_usage' => fake()->numberBetween(4, 50),
            'unit_price' => fake()->numberBetween(50, 3500) * 1000,
            'criticality' => fake()->numberBetween(1, 5),
        ];
    }
}
