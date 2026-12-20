<?php

namespace App\Models;

use Database\Factories\MooraCalculationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'calculated_by',
    'calculated_by_label',
    'calculated_at',
    'spareparts_count',
    'top_sparepart_name',
    'top_sparepart_code',
    'top_yi_score',
    'criteria_snapshot',
    'sum_squares',
    'denominators',
    'notes',
])]
class MooraCalculation extends Model
{
    /** @use HasFactory<MooraCalculationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'calculated_at' => 'datetime',
            'spareparts_count' => 'integer',
            'top_yi_score' => 'float',
            'criteria_snapshot' => 'array',
            'sum_squares' => 'array',
            'denominators' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function calculator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }

    /**
     * Items ordered by alternative creation sequence (A1, A2, ...).
     *
     * @return HasMany<MooraCalculationItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(MooraCalculationItem::class)->orderBy('id');
    }

    /**
     * Items ordered by priority rank (1, 2, ...).
     *
     * @return HasMany<MooraCalculationItem, $this>
     */
    public function rankedItems(): HasMany
    {
        return $this->hasMany(MooraCalculationItem::class)->orderBy('rank')->orderBy('id');
    }
}
