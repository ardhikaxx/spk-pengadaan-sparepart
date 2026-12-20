<?php

use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('staf pengadaan can create sparepart and rop gap is calculated automatically', function () {
    $staf = User::factory()->stafPengadaan()->create();

    $response = $this->actingAs($staf)->post(route('spareparts.store'), [
        'material_number' => '10004521',
        'description' => 'Bearing 6310 ZZ',
        'current_stock' => 2,
        'rop' => 10,
        'lead_time_days' => 30,
        'annual_usage' => 24,
        'unit_price' => 450000,
        'criticality' => 5,
    ]);

    $response->assertRedirect(route('spareparts.index'));
    $response->assertSessionHas('success');

    $sparepart = Sparepart::query()->where('material_number', '10004521')->firstOrFail();
    expect($sparepart->description)->toBe('Bearing 6310 ZZ');
    expect($sparepart->rop_gap)->toBe(8);
    expect($sparepart->annual_usage)->toBe(24);
    expect($sparepart->criticality)->toBe(5);
});

test('sparepart rop gap clamps to zero when stock exceeds rop', function () {
    $sparepart = Sparepart::factory()->create([
        'current_stock' => 15,
        'rop' => 10,
    ]);

    expect($sparepart->rop_gap)->toBe(0);
    expect($sparepart->raw_rop_difference)->toBe(-5);
});

test('staf pengadaan can update and delete sparepart data', function () {
    $staf = User::factory()->stafPengadaan()->create();
    $sparepart = Sparepart::factory()->create([
        'material_number' => '10007788',
        'description' => 'Mechanical Seal 40 mm',
        'current_stock' => 2,
        'rop' => 5,
        'unit_price' => 3000000,
    ]);

    $this->actingAs($staf)->put(route('spareparts.update', $sparepart), [
        'material_number' => '10007788',
        'description' => 'Mechanical Seal 40 mm Revised',
        'current_stock' => 0,
        'rop' => 6,
        'lead_time_days' => 45,
        'annual_usage' => 12,
        'unit_price' => 3200000,
        'criticality' => 5,
    ])->assertRedirect(route('spareparts.index'));

    $sparepart->refresh();
    expect($sparepart->description)->toBe('Mechanical Seal 40 mm Revised');
    expect($sparepart->current_stock)->toBe(0);
    expect($sparepart->rop_gap)->toBe(6);
    expect($sparepart->unit_price)->toBe(3200000);

    $this->actingAs($staf)->delete(route('spareparts.destroy', $sparepart))
        ->assertRedirect(route('spareparts.index'));

    $this->assertDatabaseMissing('spareparts', ['id' => $sparepart->id]);
});

test('sparepart creation validates required fields and unique material number', function () {
    $staf = User::factory()->stafPengadaan()->create();
    Sparepart::factory()->create(['material_number' => '10002210']);

    $this->actingAs($staf)->post(route('spareparts.store'), [])
        ->assertSessionHasErrors([
            'material_number',
            'description',
            'current_stock',
            'rop',
            'lead_time_days',
            'annual_usage',
            'unit_price',
        ]);

    $this->actingAs($staf)->post(route('spareparts.store'), [
        'material_number' => '10002210',
        'description' => 'Duplicate Material',
        'current_stock' => 1,
        'rop' => 5,
        'lead_time_days' => 10,
        'annual_usage' => 12,
        'unit_price' => 100000,
    ])->assertSessionHasErrors('material_number');
});

test('staf pengadaan can filter spareparts by material number or description', function () {
    $staf = User::factory()->stafPengadaan()->create();
    Sparepart::factory()->create(['material_number' => '10004521', 'description' => 'Bearing 6310 ZZ']);
    Sparepart::factory()->create(['material_number' => '10002210', 'description' => 'V-Belt B-85', 'current_stock' => 20, 'rop' => 10]);

    $this->actingAs($staf)
        ->get(route('spareparts.index', ['q' => 'Bearing']))
        ->assertOk()
        ->assertViewHas('spareparts', fn ($spareparts): bool => $spareparts->pluck('material_number')->all() === ['10004521'])
        ->assertSee('Bearing 6310 ZZ')
        ->assertDontSee('V-Belt B-85');
});
