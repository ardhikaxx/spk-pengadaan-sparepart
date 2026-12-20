<?php

namespace App\Models;

use Database\Factories\SparepartFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;

#[Fillable([
    'material_number',
    'description',
    'current_stock',
    'rop',
    'lead_time_days',
    'annual_usage',
    'unit_price',
    'criticality',
])]
class Sparepart extends Model
{
    /** @use HasFactory<SparepartFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'current_stock' => 'integer',
            'rop' => 'integer',
            'lead_time_days' => 'integer',
            'annual_usage' => 'integer',
            'unit_price' => 'integer',
            'criticality' => 'integer',
        ];
    }

    /**
     * Selisih stok terhadap ROP (ROP - stok saat ini, minimal 0 untuk MOORA).
     *
     * @return Attribute<int, never>
     */
    protected function ropGap(): Attribute
    {
        return Attribute::make(
            get: fn (): int => max(0, $this->rop - $this->current_stock),
        );
    }

    /**
     * Selisih mentah (ROP - stok saat ini; negatif berarti stok di atas ROP).
     *
     * @return Attribute<int, never>
     */
    protected function rawRopDifference(): Attribute
    {
        return Attribute::make(
            get: fn (): int => $this->rop - $this->current_stock,
        );
    }

    public function criterionValue(string $fieldKey): float
    {
        return match ($fieldKey) {
            'criticality' => (float) $this->criticality,
            'lead_time_days' => (float) $this->lead_time_days,
            'rop_gap' => (float) $this->rop_gap,
            'annual_usage' => (float) $this->annual_usage,
            'unit_price' => (float) $this->unit_price,
            default => throw new InvalidArgumentException("Unknown criterion field key: {$fieldKey}"),
        };
    }

    /**
     * @return HasMany<UsageLog, $this>
     */
    public function usageLogs(): HasMany
    {
        return $this->hasMany(UsageLog::class);
    }

    /**
     * @return HasMany<MooraCalculationItem, $this>
     */
    public function calculationItems(): HasMany
    {
        return $this->hasMany(MooraCalculationItem::class);
    }
}
