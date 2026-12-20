<?php

namespace Database\Factories;

use App\Models\MooraCalculation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MooraCalculation>
 */
class MooraCalculationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'calculated_by' => User::factory(),
            'calculated_by_label' => 'Staf Pengadaan',
            'calculated_at' => now(),
            'spareparts_count' => 1,
            'top_sparepart_name' => 'Bearing 6310 ZZ',
            'top_sparepart_code' => '10004521',
            'top_yi_score' => 0.4174,
            'criteria_snapshot' => [],
            'sum_squares' => [],
            'denominators' => [],
            'notes' => null,
        ];
    }
}
