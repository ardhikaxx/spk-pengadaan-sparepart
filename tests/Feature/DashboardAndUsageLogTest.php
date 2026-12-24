<?php

use App\Models\Sparepart;
use App\Models\UsageLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('dashboard displays usage summary and links to dedicated usage logs menu without inline form', function () {
    $staf = User::factory()->stafPengadaan()->create();
    Sparepart::factory()->create(['description' => 'V-Belt B-85', 'annual_usage' => 40]);

    $this->actingAs($staf)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Ringkasan pemakaian sparepart')
        ->assertSee('V-Belt B-85')
        ->assertSee(route('usage-logs.index'))
        ->assertDontSee('Prioritas teratas')
        ->assertDontSee('Lihat semua peringkat')
        ->assertDontSee('notifToggle', false)
        ->assertDontSee('Notifikasi Stok')
        ->assertDontSee('Simpan pemakaian')
        ->assertDontSee('Catat pemakaian')
        ->assertDontSee('Kelola pemakaian')
        ->assertDontSee('Hitung prioritas')
        ->assertDontSee(route('moora.calculate'), false);
});

test('usage logs page lists records and supports filtering by sparepart', function () {
    $staf = User::factory()->stafPengadaan()->create();
    $sp1 = Sparepart::factory()->create(['description' => 'Bearing 6310 ZZ', 'current_stock' => 20, 'rop' => 10]);
    $sp2 = Sparepart::factory()->create(['description' => 'V-Belt B-85', 'current_stock' => 20, 'rop' => 10]);

    UsageLog::factory()->create(['sparepart_id' => $sp1->id, 'notes' => 'Log Bearing']);
    UsageLog::factory()->create(['sparepart_id' => $sp2->id, 'notes' => 'Log Belt']);

    $this->actingAs($staf)
        ->get(route('usage-logs.index', ['sparepart_id' => $sp1->id]))
        ->assertOk()
        ->assertViewHas('usageLogs', fn ($logs): bool => $logs->count() === 1 && $logs->first()->sparepart_id === $sp1->id)
        ->assertSee('Log Bearing')
        ->assertDontSee('Log Belt');
});

test('staf pengadaan can record usage log and increment annual usage for dates within 12 months', function () {
    $staf = User::factory()->stafPengadaan()->create();
    $sparepart = Sparepart::factory()->create([
        'description' => 'V-Belt B-85',
        'annual_usage' => 40,
    ]);

    $this->actingAs($staf)->post(route('usage-logs.store'), [
        'sparepart_id' => $sparepart->id,
        'usage_date' => today()->subDays(3)->toDateString(),
        'quantity' => 5,
        'notes' => 'Penggantian rutin conveyor',
    ])->assertRedirect(route('usage-logs.index'));

    expect($sparepart->fresh()->annual_usage)->toBe(45);
    $this->assertDatabaseHas('usage_logs', [
        'sparepart_id' => $sparepart->id,
        'recorded_by' => $staf->id,
        'quantity' => 5,
        'notes' => 'Penggantian rutin conveyor',
    ]);
});

test('usage log older than 12 months is saved without altering 12-month annual usage', function () {
    $staf = User::factory()->stafPengadaan()->create();
    $sparepart = Sparepart::factory()->create(['annual_usage' => 24]);

    $this->actingAs($staf)->post(route('usage-logs.store'), [
        'sparepart_id' => $sparepart->id,
        'usage_date' => today()->subMonths(14)->toDateString(),
        'quantity' => 6,
    ])->assertRedirect(route('usage-logs.index'));

    expect($sparepart->fresh()->annual_usage)->toBe(24);
    expect(UsageLog::query()->count())->toBe(1);
});

test('deleting recent usage log adjusts annual usage safely', function () {
    $staf = User::factory()->stafPengadaan()->create();
    $sparepart = Sparepart::factory()->create(['annual_usage' => 10]);
    $log = UsageLog::factory()->create([
        'sparepart_id' => $sparepart->id,
        'usage_date' => today()->subDays(2)->toDateString(),
        'quantity' => 4,
    ]);

    $this->actingAs($staf)->delete(route('usage-logs.destroy', $log))
        ->assertRedirect(route('usage-logs.index'));

    expect($sparepart->fresh()->annual_usage)->toBe(6);
    $this->assertDatabaseMissing('usage_logs', ['id' => $log->id]);
});

test('usage log rejects invalid quantity or missing sparepart', function () {
    $staf = User::factory()->stafPengadaan()->create();

    $this->actingAs($staf)->post(route('usage-logs.store'), [
        'sparepart_id' => 99999,
        'usage_date' => '',
        'quantity' => 0,
    ])->assertSessionHasErrors(['sparepart_id', 'usage_date', 'quantity']);
});
