<?php

namespace App\Models;

use App\Enums\CriterionType;
use Database\Factories\CriterionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'code',
    'name',
    'description',
    'type',
    'data_source',
    'field_key',
    'weight',
    'sort_order',
])]
class Criterion extends Model
{
    /** @use HasFactory<CriterionFactory> */
    use HasFactory;

    protected $table = 'criteria';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => CriterionType::class,
            'weight' => 'float',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<Criterion>  $query
     * @return Builder<Criterion>
     */
    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function isBenefit(): bool
    {
        return $this->type === CriterionType::Benefit;
    }

    public function isCost(): bool
    {
        return $this->type === CriterionType::Cost;
    }
}
