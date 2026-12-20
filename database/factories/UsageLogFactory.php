<?php

namespace Database\Factories;

use App\Models\Sparepart;
use App\Models\UsageLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UsageLog>
 */
class UsageLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sparepart_id' => Sparepart::factory(),
            'recorded_by' => User::factory(),
            'usage_date' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'quantity' => fake()->numberBetween(1, 10),
            'notes' => null,
        ];
    }
}
