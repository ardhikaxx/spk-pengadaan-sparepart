<?php

use App\Enums\CriterionType;
use App\Enums\PriorityLevel;
use App\Models\Criterion;
use App\Models\Sparepart;
use App\Services\MooraCalculator;
use Illuminate\Support\Collection;

function sampleCriteriaCollection(): Collection
{
    return collect([
        new Criterion(['code' => 'C1', 'name' => 'Kritikalitas', 'description' => 'Skala 1-5', 'type' => CriterionType::Benefit, 'data_source' => 'Wawancara divisi', 'field_key' => 'criticality', 'weight' => 30]),
        new Criterion(['code' => 'C2', 'name' => 'Lead time', 'description' => 'Hari', 'type' => CriterionType::Benefit, 'data_source' => 'SAP', 'field_key' => 'lead_time_days', 'weight' => 20]),
        new Criterion(['code' => 'C3', 'name' => 'Selisih stok terhadap ROP', 'description' => 'ROP - stok', 'type' => CriterionType::Benefit, 'data_source' => 'SAP', 'field_key' => 'rop_gap', 'weight' => 20]),
        new Criterion(['code' => 'C4', 'name' => 'Riwayat pemakaian', 'description' => '12 bulan', 'type' => CriterionType::Benefit, 'data_source' => 'SAP', 'field_key' => 'annual_usage', 'weight' => 20]),
        new Criterion(['code' => 'C5', 'name' => 'Harga satuan', 'description' => 'Rp', 'type' => CriterionType::Cost, 'data_source' => 'SAP', 'field_key' => 'unit_price', 'weight' => 10]),
    ]);
}

function sampleSparepartsCollection(): Collection
{
    return collect([
        new Sparepart(['material_number' => '10004521', 'description' => 'Bearing 6310 ZZ', 'current_stock' => 2, 'rop' => 10, 'lead_time_days' => 30, 'annual_usage' => 24, 'unit_price' => 450000, 'criticality' => 5]),
        new Sparepart(['material_number' => '10007788', 'description' => 'Mechanical Seal 40 mm', 'current_stock' => 0, 'rop' => 3, 'lead_time_days' => 60, 'annual_usage' => 6, 'unit_price' => 3200000, 'criticality' => 5]),
        new Sparepart(['material_number' => '10002210', 'description' => 'V-Belt B-85', 'current_stock' => 3, 'rop' => 15, 'lead_time_days' => 14, 'annual_usage' => 40, 'unit_price' => 85000, 'criticality' => 3]),
        new Sparepart(['material_number' => '10009134', 'description' => 'Contactor 3P 40A', 'current_stock' => 1, 'rop' => 3, 'lead_time_days' => 21, 'annual_usage' => 10, 'unit_price' => 620000, 'criticality' => 4]),
        new Sparepart(['material_number' => '10006672', 'description' => 'Proximity Sensor M18', 'current_stock' => 1, 'rop' => 6, 'lead_time_days' => 45, 'annual_usage' => 12, 'unit_price' => 380000, 'criticality' => 4]),
        new Sparepart(['material_number' => '10003905', 'description' => 'Hydraulic Hose 1/2"', 'current_stock' => 2, 'rop' => 8, 'lead_time_days' => 7, 'annual_usage' => 18, 'unit_price' => 150000, 'criticality' => 2]),
    ]);
}

test('moora calculator reproduces exact intermediate steps and ranking from specification', function () {
    $calculator = new MooraCalculator;
    $result = $calculator->calculate(sampleSparepartsCollection(), sampleCriteriaCollection());

    // Step 2: Sum of squares & normalization divisors
    expect($result['sum_squares']['C1'])->toBe(95.0);
    expect($result['sum_squares']['C2'])->toBe(7211.0);
    expect($result['sum_squares']['C3'])->toBe(282.0);
    expect($result['sum_squares']['C4'])->toBe(2780.0);
    expect($result['sum_squares']['C5'])->toBe(11001025000000.0);

    expect(round($result['denominators']['C1'], 4))->toBe(9.7468);
    expect(round($result['denominators']['C2'], 4))->toBe(84.9176);
    expect(round($result['denominators']['C3'], 4))->toBe(16.7929);
    expect(round($result['denominators']['C4'], 4))->toBe(52.7257);
    expect(round($result['denominators']['C5'], 2))->toBe(3316779.31);

    // Step 3: Normalized values spot-check (A1 Bearing 6310 ZZ)
    $a1 = $result['items'][0];
    expect(round($a1['normalized_values']['C1'], 4))->toBe(0.5130);
    expect(round($a1['normalized_values']['C2'], 4))->toBe(0.3533);
    expect(round($a1['normalized_values']['C3'], 4))->toBe(0.4764);
    expect(round($a1['normalized_values']['C4'], 4))->toBe(0.4552);
    expect(round($a1['normalized_values']['C5'], 4))->toBe(0.1357);

    // Step 5: Exact ranked order, Yi scores, and priority tiers
    $expectedRanking = [
        ['alt' => 'A3', 'name' => 'V-Belt B-85', 'yi' => 0.4174, 'priority' => 'Tinggi'],
        ['alt' => 'A1', 'name' => 'Bearing 6310 ZZ', 'yi' => 0.3973, 'priority' => 'Tinggi'],
        ['alt' => 'A5', 'name' => 'Proximity Sensor M18', 'yi' => 0.3227, 'priority' => 'Sedang'],
        ['alt' => 'A2', 'name' => 'Mechanical Seal 40 mm', 'yi' => 0.2572, 'priority' => 'Sedang'],
        ['alt' => 'A4', 'name' => 'Contactor 3P 40A', 'yi' => 0.2156, 'priority' => 'Rendah'],
        ['alt' => 'A6', 'name' => 'Hydraulic Hose 1/2"', 'yi' => 0.2133, 'priority' => 'Rendah'],
    ];

    foreach ($expectedRanking as $idx => $expected) {
        $actual = $result['ranked'][$idx];
        expect($actual['rank'])->toBe($idx + 1);
        expect($actual['alt_code'])->toBe($expected['alt']);
        expect($actual['description'])->toBe($expected['name']);
        expect(round($actual['yi_score'], 4))->toBe($expected['yi']);
        expect($actual['priority'])->toBe($expected['priority']);
    }
});

test('moora calculator handles zero-valued criterion columns without division by zero', function () {
    $spareparts = collect([
        new Sparepart(['material_number' => '1001', 'description' => 'Part A', 'current_stock' => 15, 'rop' => 10, 'lead_time_days' => 10, 'annual_usage' => 0, 'unit_price' => 100000, 'criticality' => 4]),
        new Sparepart(['material_number' => '1002', 'description' => 'Part B', 'current_stock' => 20, 'rop' => 10, 'lead_time_days' => 20, 'annual_usage' => 0, 'unit_price' => 200000, 'criticality' => 3]),
    ]);

    $calculator = new MooraCalculator;
    $result = $calculator->calculate($spareparts, sampleCriteriaCollection());

    expect($result['denominators']['C3'])->toBe(0.0);
    expect($result['denominators']['C4'])->toBe(0.0);
    expect($result['items'][0]['normalized_values']['C3'])->toBe(0.0);
    expect($result['items'][0]['normalized_values']['C4'])->toBe(0.0);
    expect($result['ranked'])->toHaveCount(2);
});

test('moora calculator throws when total weight is not 100 percent', function () {
    $criteria = sampleCriteriaCollection();
    $criteria[0]->weight = 25; // Total becomes 95%

    $calculator = new MooraCalculator;

    expect(fn () => $calculator->calculate(sampleSparepartsCollection(), $criteria))
        ->toThrow(DomainException::class, 'Total bobot harus tepat 100%');
});

test('moora calculator throws when spareparts list is empty', function () {
    $calculator = new MooraCalculator;

    expect(fn () => $calculator->calculate(collect(), sampleCriteriaCollection()))
        ->toThrow(DomainException::class, 'Minimal satu data sparepart');
});

test('moora priority tiering adapts cleanly for small and large alternative counts', function () {
    $calculator = new MooraCalculator;

    expect($calculator->determinePriority(1, 1))->toBe(PriorityLevel::Tinggi);
    expect($calculator->determinePriority(1, 2))->toBe(PriorityLevel::Tinggi);
    expect($calculator->determinePriority(2, 2))->toBe(PriorityLevel::Sedang);
    expect($calculator->determinePriority(1, 3))->toBe(PriorityLevel::Tinggi);
    expect($calculator->determinePriority(2, 3))->toBe(PriorityLevel::Sedang);
    expect($calculator->determinePriority(3, 3))->toBe(PriorityLevel::Rendah);
});
