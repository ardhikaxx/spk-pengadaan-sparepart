<?php

use App\Enums\CriterionType;
use App\Models\Criterion;
use App\Models\MooraCalculation;
use App\Models\Sparepart;
use App\Models\User;
use Database\Seeders\CriterionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('staf pengadaan can update criteria types, weights totaling 100 percent, and sparepart criticality', function () {
    $this->seed(CriterionSeeder::class);
    $staf = User::factory()->stafPengadaan()->create();
    $sparepart = Sparepart::factory()->create(['criticality' => 2]);
    $criteria = Criterion::query()->ordered()->get();

    $payloadCriteria = [
        ['id' => $criteria[0]->id, 'type' => 'benefit', 'weight' => 35],
        ['id' => $criteria[1]->id, 'type' => 'benefit', 'weight' => 20],
        ['id' => $criteria[2]->id, 'type' => 'benefit', 'weight' => 15],
        ['id' => $criteria[3]->id, 'type' => 'benefit', 'weight' => 15],
        ['id' => $criteria[4]->id, 'type' => 'cost', 'weight' => 15],
    ];

    $this->actingAs($staf)->put(route('criteria.update'), [
        'criteria' => $payloadCriteria,
        'criticality' => [$sparepart->id => 5],
        'calculate_after' => '0',
    ])->assertRedirect(route('criteria.index'));

    expect($criteria[0]->fresh()->weight)->toBe(35.0);
    expect($criteria[4]->fresh()->type)->toBe(CriterionType::Cost);
    expect($criteria[4]->fresh()->weight)->toBe(15.0);
    expect($sparepart->fresh()->criticality)->toBe(5);
});

test('criteria update rejects weights that do not sum to 100 percent', function () {
    $this->seed(CriterionSeeder::class);
    $staf = User::factory()->stafPengadaan()->create();
    $criteria = Criterion::query()->ordered()->get();

    $payloadCriteria = [
        ['id' => $criteria[0]->id, 'type' => 'benefit', 'weight' => 30],
        ['id' => $criteria[1]->id, 'type' => 'benefit', 'weight' => 20],
        ['id' => $criteria[2]->id, 'type' => 'benefit', 'weight' => 20],
        ['id' => $criteria[3]->id, 'type' => 'benefit', 'weight' => 15],
        ['id' => $criteria[4]->id, 'type' => 'cost', 'weight' => 10], // Total = 95%
    ];

    $this->actingAs($staf)->put(route('criteria.update'), [
        'criteria' => $payloadCriteria,
    ])->assertSessionHasErrors('criteria');

    // Original weights remain unchanged
    expect($criteria[3]->fresh()->weight)->toBe(20.0);
});

test('criteria update rejects criticality score outside 1 to 5 range', function () {
    $this->seed(CriterionSeeder::class);
    $staf = User::factory()->stafPengadaan()->create();
    $sparepart = Sparepart::factory()->create(['criticality' => 3]);
    $criteria = Criterion::query()->ordered()->get();

    $payloadCriteria = $criteria->map(fn (Criterion $c): array => [
        'id' => $c->id,
        'type' => $c->type->value,
        'weight' => $c->weight,
    ])->all();

    $this->actingAs($staf)->put(route('criteria.update'), [
        'criteria' => $payloadCriteria,
        'criticality' => [$sparepart->id => 6],
    ])->assertSessionHasErrors("criticality.{$sparepart->id}");

    expect($sparepart->fresh()->criticality)->toBe(3);
});

test('save and calculate moora persists new calculation snapshot and redirects to results', function () {
    $this->seed(CriterionSeeder::class);
    $staf = User::factory()->stafPengadaan()->create();
    $sp1 = Sparepart::factory()->create(['description' => 'V-Belt B-85', 'criticality' => 3]);
    $sp2 = Sparepart::factory()->create(['description' => 'Bearing 6310 ZZ', 'criticality' => 5]);
    $criteria = Criterion::query()->ordered()->get();

    $payloadCriteria = $criteria->map(fn (Criterion $c): array => [
        'id' => $c->id,
        'type' => $c->type->value,
        'weight' => $c->weight,
    ])->all();

    $response = $this->actingAs($staf)->put(route('criteria.update'), [
        'criteria' => $payloadCriteria,
        'criticality' => [
            $sp1->id => 4,
            $sp2->id => 5,
        ],
        'calculate_after' => '1',
    ]);

    $latest = MooraCalculation::query()->latest('id')->firstOrFail();
    $response->assertRedirect(route('results.index', ['calculation' => $latest->id]));

    expect($latest->spareparts_count)->toBe(2);
    expect($sp1->fresh()->criticality)->toBe(4);
});
