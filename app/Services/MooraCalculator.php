<?php

namespace App\Services;

use App\Enums\CriterionType;
use App\Enums\PriorityLevel;
use App\Models\Criterion;
use App\Models\MooraCalculation;
use App\Models\Sparepart;
use App\Models\User;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MooraCalculator
{
    /**
     * Compute all MOORA calculation steps without persisting to database.
     *
     * @param  Collection<int, Sparepart>  $spareparts
     * @param  Collection<int, Criterion>  $criteria
     * @return array{
     *     criteria_snapshot: array<int, array{code: string, name: string, description: string, type: string, data_source: string, field_key: string, weight: float}>,
     *     sum_squares: array<string, float>,
     *     denominators: array<string, float>,
     *     items: array<int, array<string, mixed>>,
     *     ranked: array<int, array<string, mixed>>
     * }
     */
    public function calculate(Collection $spareparts, Collection $criteria): array
    {
        if ($spareparts->isEmpty()) {
            throw new DomainException('Minimal satu data sparepart diperlukan untuk menghitung MOORA.');
        }

        if ($criteria->isEmpty()) {
            throw new DomainException('Data kriteria penilaian belum tersedia.');
        }

        $totalWeight = (float) $criteria->sum(fn (Criterion $criterion): float => (float) $criterion->weight);
        if (abs($totalWeight - 100.0) > 0.01) {
            throw new DomainException(sprintf('Total bobot kriteria saat ini %.2f%%. Total bobot harus tepat 100%%.', $totalWeight));
        }

        $orderedSpareparts = $spareparts->values();
        $orderedCriteria = $criteria->values();

        $criteriaSnapshot = $orderedCriteria->map(fn (Criterion $criterion): array => [
            'code' => $criterion->code,
            'name' => $criterion->name,
            'description' => $criterion->description,
            'type' => $criterion->type->value,
            'data_source' => $criterion->data_source,
            'field_key' => $criterion->field_key,
            'weight' => (float) $criterion->weight,
        ])->all();

        $rawRows = [];
        foreach ($orderedSpareparts as $index => $sparepart) {
            $rawValues = [];
            foreach ($orderedCriteria as $criterion) {
                $rawValues[$criterion->code] = $sparepart->criterionValue($criterion->field_key);
            }

            $rawRows[] = [
                'index' => $index,
                'alt_code' => 'A'.($index + 1),
                'sparepart' => $sparepart,
                'raw_values' => $rawValues,
            ];
        }

        $sumSquares = [];
        $denominators = [];
        foreach ($orderedCriteria as $criterion) {
            $code = $criterion->code;
            $sq = 0.0;
            foreach ($rawRows as $row) {
                $val = (float) $row['raw_values'][$code];
                $sq += $val * $val;
            }
            $sumSquares[$code] = $sq;
            $denominators[$code] = $sq > 0.0 ? sqrt($sq) : 0.0;
        }

        $computedRows = [];
        foreach ($rawRows as $row) {
            /** @var Sparepart $sparepart */
            $sparepart = $row['sparepart'];
            $normalizedValues = [];
            $weightedValues = [];
            $benefitSum = 0.0;
            $costSum = 0.0;

            foreach ($orderedCriteria as $criterion) {
                $code = $criterion->code;
                $raw = (float) $row['raw_values'][$code];
                $denominator = $denominators[$code];
                $normalized = $denominator > 0.0 ? ($raw / $denominator) : 0.0;
                $weightRatio = ((float) $criterion->weight) / 100.0;
                $weighted = $normalized * $weightRatio;

                $normalizedValues[$code] = $normalized;
                $weightedValues[$code] = $weighted;

                if ($criterion->type === CriterionType::Benefit) {
                    $benefitSum += $weighted;
                } else {
                    $costSum += $weighted;
                }
            }

            $yiScore = $benefitSum - $costSum;

            $computedRows[] = [
                'index' => $row['index'],
                'sparepart_id' => $sparepart->id,
                'alt_code' => $row['alt_code'],
                'material_number' => $sparepart->material_number,
                'description' => $sparepart->description,
                'current_stock' => $sparepart->current_stock,
                'rop' => $sparepart->rop,
                'rop_gap' => $sparepart->rop_gap,
                'lead_time_days' => $sparepart->lead_time_days,
                'annual_usage' => $sparepart->annual_usage,
                'unit_price' => $sparepart->unit_price,
                'criticality' => $sparepart->criticality,
                'raw_values' => $row['raw_values'],
                'normalized_values' => $normalizedValues,
                'weighted_values' => $weightedValues,
                'benefit_sum' => $benefitSum,
                'cost_sum' => $costSum,
                'yi_score' => $yiScore,
            ];
        }

        $ranked = $computedRows;
        usort($ranked, static function (array $a, array $b): int {
            $yiComparison = $b['yi_score'] <=> $a['yi_score'];
            if ($yiComparison !== 0) {
                return $yiComparison;
            }

            $critComparison = $b['criticality'] <=> $a['criticality'];
            if ($critComparison !== 0) {
                return $critComparison;
            }

            $gapComparison = $b['rop_gap'] <=> $a['rop_gap'];
            if ($gapComparison !== 0) {
                return $gapComparison;
            }

            return $a['index'] <=> $b['index'];
        });

        $totalItems = count($ranked);
        $rankMetadataByIndex = [];
        foreach ($ranked as $rankIndex => &$item) {
            $rank = $rankIndex + 1;
            $priority = $this->determinePriority($rank, $totalItems);
            $item['rank'] = $rank;
            $item['priority'] = $priority->value;

            $rankMetadataByIndex[$item['index']] = [
                'rank' => $rank,
                'priority' => $priority->value,
            ];
        }
        unset($item);

        foreach ($computedRows as &$row) {
            $row['rank'] = $rankMetadataByIndex[$row['index']]['rank'];
            $row['priority'] = $rankMetadataByIndex[$row['index']]['priority'];
        }
        unset($row);

        return [
            'criteria_snapshot' => $criteriaSnapshot,
            'sum_squares' => $sumSquares,
            'denominators' => $denominators,
            'items' => $computedRows,
            'ranked' => $ranked,
        ];
    }

    /**
     * Execute MOORA calculation and store an immutable historical snapshot.
     *
     * @param  Collection<int, Sparepart>|null  $spareparts
     * @param  Collection<int, Criterion>|null  $criteria
     */
    public function calculateAndPersist(
        ?User $user = null,
        ?CarbonInterface $calculatedAt = null,
        ?string $notes = null,
        ?Collection $spareparts = null,
        ?Collection $criteria = null,
    ): MooraCalculation {
        $spareparts ??= Sparepart::query()->orderBy('id')->get();
        $criteria ??= Criterion::query()->ordered()->get();

        $result = $this->calculate($spareparts, $criteria);
        $topItem = $result['ranked'][0] ?? null;

        return DB::transaction(function () use ($result, $topItem, $user, $calculatedAt, $notes): MooraCalculation {
            $calculation = MooraCalculation::query()->create([
                'calculated_by' => $user?->id,
                'calculated_by_label' => $user !== null ? $user->role->label() : 'Staf Pengadaan',
                'calculated_at' => $calculatedAt ?? now(),
                'spareparts_count' => count($result['items']),
                'top_sparepart_name' => $topItem['description'] ?? null,
                'top_sparepart_code' => $topItem['material_number'] ?? null,
                'top_yi_score' => $topItem['yi_score'] ?? null,
                'criteria_snapshot' => $result['criteria_snapshot'],
                'sum_squares' => $result['sum_squares'],
                'denominators' => $result['denominators'],
                'notes' => $notes,
            ]);

            foreach ($result['items'] as $row) {
                $calculation->items()->create([
                    'sparepart_id' => $row['sparepart_id'],
                    'alt_code' => $row['alt_code'],
                    'material_number' => $row['material_number'],
                    'description' => $row['description'],
                    'current_stock' => $row['current_stock'],
                    'rop' => $row['rop'],
                    'rop_gap' => $row['rop_gap'],
                    'lead_time_days' => $row['lead_time_days'],
                    'annual_usage' => $row['annual_usage'],
                    'unit_price' => $row['unit_price'],
                    'criticality' => $row['criticality'],
                    'raw_values' => $row['raw_values'],
                    'normalized_values' => $row['normalized_values'],
                    'weighted_values' => $row['weighted_values'],
                    'benefit_sum' => $row['benefit_sum'],
                    'cost_sum' => $row['cost_sum'],
                    'yi_score' => $row['yi_score'],
                    'rank' => $row['rank'],
                    'priority' => $row['priority'],
                ]);
            }

            return $calculation->load(['items', 'rankedItems']);
        });
    }

    public function determinePriority(int $rank, int $totalItems): PriorityLevel
    {
        if ($totalItems <= 1) {
            return PriorityLevel::Tinggi;
        }

        if ($totalItems === 2) {
            return $rank === 1 ? PriorityLevel::Tinggi : PriorityLevel::Sedang;
        }

        $highLimit = (int) ceil($totalItems / 3);
        $mediumLimit = (int) ceil((2 * $totalItems) / 3);

        if ($rank <= $highLimit) {
            return PriorityLevel::Tinggi;
        }

        if ($rank <= $mediumLimit) {
            return PriorityLevel::Sedang;
        }

        return PriorityLevel::Rendah;
    }
}
