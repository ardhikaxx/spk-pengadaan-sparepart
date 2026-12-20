<?php

namespace App\Models;

use App\Enums\PriorityLevel;
use Database\Factories\MooraCalculationItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'moora_calculation_id',
    'sparepart_id',
    'alt_code',
    'material_number',
    'description',
    'current_stock',
    'rop',
    'rop_gap',
    'lead_time_days',
    'annual_usage',
    'unit_price',
    'criticality',
    'raw_values',
    'normalized_values',
    'weighted_values',
    'benefit_sum',
    'cost_sum',
    'yi_score',
    'rank',
    'priority',
])]
class MooraCalculationItem extends Model
{
    /** @use HasFactory<MooraCalculationItemFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'current_stock' => 'integer',
            'rop' => 'integer',
            'rop_gap' => 'integer',
            'lead_time_days' => 'integer',
            'annual_usage' => 'integer',
            'unit_price' => 'integer',
            'criticality' => 'integer',
            'raw_values' => 'array',
            'normalized_values' => 'array',
            'weighted_values' => 'array',
            'benefit_sum' => 'float',
            'cost_sum' => 'float',
            'yi_score' => 'float',
            'rank' => 'integer',
            'priority' => PriorityLevel::class,
        ];
    }

    /**
     * @return BelongsTo<MooraCalculation, $this>
     */
    public function calculation(): BelongsTo
    {
        return $this->belongsTo(MooraCalculation::class, 'moora_calculation_id');
    }

    /**
     * @return BelongsTo<Sparepart, $this>
     */
    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }
}
