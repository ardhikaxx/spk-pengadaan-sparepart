<?php

namespace Database\Factories;

use App\Enums\PriorityLevel;
use App\Models\MooraCalculation;
use App\Models\MooraCalculationItem;
use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MooraCalculationItem>
 */
class MooraCalculationItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'moora_calculation_id' => MooraCalculation::factory(),
            'sparepart_id' => Sparepart::factory(),
            'alt_code' => 'A1',
            'material_number' => '10004521',
            'description' => 'Bearing 6310 ZZ',
            'current_stock' => 2,
            'rop' => 10,
            'rop_gap' => 8,
            'lead_time_days' => 30,
            'annual_usage' => 24,
            'unit_price' => 450000,
            'criticality' => 5,
            'raw_values' => ['C1' => 5, 'C2' => 30, 'C3' => 8, 'C4' => 24, 'C5' => 450000],
            'normalized_values' => ['C1' => 0.5, 'C2' => 0.5, 'C3' => 0.5, 'C4' => 0.5, 'C5' => 0.5],
            'weighted_values' => ['C1' => 0.15, 'C2' => 0.1, 'C3' => 0.1, 'C4' => 0.1, 'C5' => 0.05],
            'benefit_sum' => 0.45,
            'cost_sum' => 0.05,
            'yi_score' => 0.40,
            'rank' => 1,
            'priority' => PriorityLevel::Tinggi,
        ];
    }
}
