<?php

use App\Models\MooraCalculation;
use App\Models\Sparepart;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('seeded calculation displays exact steps, ranking, and history across pages', function () {
    $this->seed(DatabaseSeeder::class);
    $staf = User::query()->where('username', 'staf')->firstOrFail();

    $this->actingAs($staf);

    // Step-by-step calculation page with C1-C5 explanations
    $this->get(route('moora.index'))
        ->assertOk()
        ->assertSee('Keterangan kriteria (C1')
        ->assertSee('Skala 1-5, makin kritis makin tinggi')
        ->assertSee('ROP dikurangi stok saat ini')
        ->assertSee('Matriks keputusan (x)')
        ->assertSee('Pembagi normalisasi')
        ->assertSee('Matriks ternormalisasi (x*)')
        ->assertSee('Matriks ternormalisasi terbobot')
        ->assertSee('Nilai optimasi (Yi) dan peringkat')
        ->assertSee('0.4174')
        ->assertSee('0.3973');

    // Priority ranking page with C1-C5 legend
    $this->get(route('results.index'))
        ->assertOk()
        ->assertSee('Keterangan Kriteria (C1')
        ->assertSee('Makin lama datang, makin cepat harus dipesan')
        ->assertSee('V-Belt B-85')
        ->assertSee('Bearing 6310 ZZ')
        ->assertSee('Tinggi')
        ->assertSee('Sedang')
        ->assertSee('Rendah');

    // History page
    $this->get(route('history.index'))
        ->assertOk()
        ->assertSee('Riwayat perhitungan MOORA')
        ->assertSee('V-Belt B-85');
});

test('recalculating saves new history entry while preserving prior calculation snapshots', function () {
    $this->seed(DatabaseSeeder::class);
    $staf = User::query()->where('username', 'staf')->firstOrFail();
    $firstCalc = MooraCalculation::query()->firstOrFail();

    // Update a sparepart and run a fresh calculation
    $bearing = Sparepart::query()->where('material_number', '10004521')->firstOrFail();
    $bearing->update(['annual_usage' => 90, 'current_stock' => 0, 'rop' => 25]);

    $this->actingAs($staf)->post(route('moora.calculate'), [
        'redirect_to' => 'results',
    ])->assertRedirect();

    expect(MooraCalculation::query()->count())->toBe(2);
    $secondCalc = MooraCalculation::query()->latest('id')->firstOrFail();

    expect($firstCalc->fresh()->top_sparepart_name)->toBe('V-Belt B-85');
    expect($secondCalc->top_sparepart_name)->toBe('Bearing 6310 ZZ');

    // Viewing historical run still shows original V-Belt B-85 as #1
    $this->actingAs($staf)
        ->get(route('results.index', ['calculation' => $firstCalc->id]))
        ->assertOk()
        ->assertSee('Menampilkan hasil riwayat tanggal')
        ->assertSee('0.4174');
});

test('excel export generates a valid multi-sheet xlsx workbook containing calculation data', function () {
    $this->seed(DatabaseSeeder::class);
    $staf = User::query()->where('username', 'staf')->firstOrFail();
    $calculation = MooraCalculation::query()->firstOrFail();

    $response = $this->actingAs($staf)->get(route('calculations.export', [
        'calculation' => $calculation->id,
        'format' => 'xlsx',
        'include_ranking' => 1,
        'include_details' => 1,
    ]));

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    $binary = $response->getContent();
    expect(substr($binary, 0, 2))->toBe('PK');

    $tempFile = tempnam(sys_get_temp_dir(), 'test_xlsx_');
    file_put_contents($tempFile, $binary);

    $zip = new ZipArchive;
    expect($zip->open($tempFile))->toBeTrue();
    expect($zip->locateName('xl/workbook.xml'))->not->toBeFalse();
    expect($zip->locateName('xl/worksheets/sheet1.xml'))->not->toBeFalse();
    expect($zip->locateName('xl/worksheets/sheet2.xml'))->not->toBeFalse();

    $sharedStrings = $zip->getFromName('xl/sharedStrings.xml');
    expect($sharedStrings)->toContain('V-Belt B-85');
    expect($sharedStrings)->toContain('Bearing 6310 ZZ');
    expect($sharedStrings)->toContain('MATRIKS KEPUTUSAN');

    $zip->close();
    @unlink($tempFile);
});

test('pdf export generates a valid pdf document with ranking and step tables', function () {
    $this->seed(DatabaseSeeder::class);
    $staf = User::query()->where('username', 'staf')->firstOrFail();
    $calculation = MooraCalculation::query()->firstOrFail();

    $response = $this->actingAs($staf)->get(route('calculations.export', [
        'calculation' => $calculation->id,
        'format' => 'pdf',
        'include_ranking' => 1,
        'include_details' => 1,
    ]));

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/pdf');

    $binary = $response->getContent();
    expect(str_starts_with($binary, '%PDF-1.4'))->toBeTrue();
    expect(str_contains($binary, '%%EOF'))->toBeTrue();
    expect($binary)->toContain('V-Belt B-85');
    expect($binary)->toContain('0.4174');
    expect($binary)->toContain('Langkah 1: Matriks Keputusan');
    expect($binary)->toContain('Langkah 5: Nilai Optimasi');
});

test('export respects ranking-only and details-only options', function () {
    $this->seed(DatabaseSeeder::class);
    $staf = User::query()->where('username', 'staf')->firstOrFail();
    $calculation = MooraCalculation::query()->firstOrFail();

    // Ranking only PDF
    $rankingOnlyPdf = $this->actingAs($staf)->get(route('calculations.export', [
        'calculation' => $calculation->id,
        'format' => 'pdf',
        'include_ranking' => 1,
        'include_details' => 0,
    ]))->assertOk()->getContent();

    expect($rankingOnlyPdf)->toContain('Urutan Prioritas Pengadaan');
    expect($rankingOnlyPdf)->not->toContain('Langkah 3: Matriks Ternormalisasi');

    // Details only XLSX (1 sheet)
    $detailsOnlyXlsx = $this->actingAs($staf)->get(route('calculations.export', [
        'calculation' => $calculation->id,
        'format' => 'xlsx',
        'include_ranking' => 0,
        'include_details' => 1,
    ]))->assertOk()->getContent();

    $tempFile = tempnam(sys_get_temp_dir(), 'test_xlsx_details_');
    file_put_contents($tempFile, $detailsOnlyXlsx);
    $zip = new ZipArchive;
    expect($zip->open($tempFile))->toBeTrue();
    expect($zip->locateName('xl/worksheets/sheet1.xml'))->not->toBeFalse();
    expect($zip->locateName('xl/worksheets/sheet2.xml'))->toBeFalse();
    $zip->close();
    @unlink($tempFile);
});
