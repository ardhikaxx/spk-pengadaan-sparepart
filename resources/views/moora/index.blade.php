@extends('layouts.app', ['breadcrumbs' => [['label' => 'Perhitungan MOORA']]])

@section('title', 'Perhitungan MOORA')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Perhitungan MOORA</h1>
        <p class="page-subtitle">Setiap langkah perhitungan ditampilkan berurutan, untuk dicocokkan dengan hitungan manual.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('criteria.index') }}" class="btn btn-outline">Ubah kriteria &amp; bobot</a>
        <form method="POST" action="{{ route('moora.calculate') }}" style="margin:0;">
            @csrf
            <input type="hidden" name="redirect_to" value="moora">
            <button type="submit" class="btn btn-primary">
                <i data-lucide="refresh-cw" style="width:16px;height:16px;"></i>
                <span>Hitung ulang</span>
            </button>
        </form>
        @if ($calculation !== null)
            <a href="{{ route('results.index', ['calculation' => $calculation->id]) }}" class="btn btn-outline">
                Lihat hasil prioritas
            </a>
        @endif
    </div>
</div>

@if ($isHistorical && $calculation !== null)
    <div class="alert-banner">
        <i data-lucide="history" style="width:18px;height:18px;flex-shrink:0;"></i>
        <div style="flex:1;">
            Menampilkan riwayat perhitungan tanggal
            <strong>{{ $calculation->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</strong>
            (dihitung oleh {{ $calculation->calculated_by_label }}).
        </div>
        <a href="{{ route('moora.index') }}" class="btn btn-outline btn-sm">Lihat Terbaru</a>
    </div>
@endif

@if ($calculation === null)
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <i data-lucide="calculator" style="width:36px;height:36px;color:var(--text-secondary);"></i>
                <h4>Belum ada perhitungan MOORA tersimpan</h4>
                <p>Jalankan perhitungan MOORA untuk menampilkan matriks keputusan, normalisasi, pembobotan, dan nilai optimasi Yi.</p>
                <form method="POST" action="{{ route('moora.calculate') }}" style="margin-top:16px;">
                    @csrf
                    <input type="hidden" name="redirect_to" value="moora">
                    <button type="submit" class="btn btn-primary">Jalankan Perhitungan MOORA</button>
                </form>
            </div>
        </div>
    </div>
@else
    @php
        $criteria = $calculation->criteria_snapshot;
        $benefitCodes = collect($criteria)->where('type', 'benefit')->pluck('code')->implode(', ');
        $costCodes = collect($criteria)->where('type', 'cost')->pluck('code')->implode(', ');
        $shortLabel = static fn (array $criterion): string => match ($criterion['field_key'] ?? '') {
            'criticality' => 'Kritikalitas',
            'lead_time_days' => 'Lead time (hr)',
            'rop_gap' => 'Selisih ROP',
            'annual_usage' => 'Pemakaian/thn',
            'unit_price' => 'Harga (Rp)',
            default => (string) ($criterion['name'] ?? ''),
        };
    @endphp

    {{-- Criteria Legend (C1-C5) + Precision Info --}}
    <div class="grid grid-3" style="margin-bottom:20px;">
        <div class="card" style="grid-column: span 2; margin-bottom:0;">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Keterangan kriteria (C1&ndash;C5) dan bobot yang dipakai</h3>
                    <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">
                        Acuan kode C1&ndash;C5 pada seluruh matriks di bawah &bull; Tanggal hitung: {{ $calculation->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                    </div>
                </div>
                <span class="badge badge-neutral">{{ $calculation->spareparts_count }} sparepart</span>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-responsive" style="border:none;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:65px;">Kode</th>
                                <th>Nama Kriteria</th>
                                <th>Keterangan</th>
                                <th>Sumber</th>
                                <th>Jenis</th>
                                <th class="num-col">Bobot (w)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($criteria as $criterion)
                                @php $isBenefit = ($criterion['type'] ?? 'benefit') === 'benefit'; @endphp
                                <tr>
                                    <td><strong><code>{{ $criterion['code'] }}</code></strong></td>
                                    <td><strong>{{ $criterion['name'] }}</strong></td>
                                    <td style="font-size:12.5px;color:var(--text-secondary);">{{ $criterion['description'] ?? '-' }}</td>
                                    <td style="font-size:12px;color:var(--text-secondary);white-space:nowrap;">{{ $criterion['data_source'] ?? 'SAP' }}</td>
                                    <td>
                                        <span class="badge {{ $isBenefit ? 'badge-success' : 'badge-warning' }}">
                                            {{ $isBenefit ? 'Benefit' : 'Cost' }}
                                        </span>
                                    </td>
                                    <td class="num-col">
                                        <strong>{{ rtrim(rtrim(number_format((float) $criterion['weight'], 2, '.', ''), '0'), '.') }}%</strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom:0;">
            <div class="card-header">
                <h3 class="card-title">Catatan presisi</h3>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                <p style="font-size:13px;color:var(--text-secondary);line-height:1.6;">
                    Angka ditampilkan <strong>4 desimal</strong>. Sistem menghitung dengan presisi penuh,
                    jadi hasil hitungan manual yang dibulatkan di tiap langkah bisa berbeda di desimal terakhir.
                </p>
                <div style="padding:12px;background:var(--bg-main);border-radius:var(--radius-sm);border:1px solid var(--border-color);font-size:12.5px;">
                    <div><strong>Dihitung oleh:</strong> {{ $calculation->calculated_by_label }}</div>
                    <div style="margin-top:4px;"><strong>Peringkat #1:</strong> {{ $calculation->top_sparepart_name ?? '-' }}</div>
                    <div style="margin-top:4px;"><strong>Skor Yi Tertinggi:</strong> {{ number_format((float) $calculation->top_yi_score, 4, '.', '') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Step 1: Decision Matrix --}}
    <div class="card">
        <div class="card-header">
            <div class="step-heading">
                <span class="step-circle">1</span>
                <div>
                    <h3 class="card-title">Matriks keputusan (x)</h3>
                    <div style="font-size:12px;color:var(--text-secondary);">Nilai awal tiap sparepart. Selisih ROP = ROP dikurangi stok.</div>
                </div>
            </div>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive" style="border:none;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Alt.</th>
                            <th>Sparepart</th>
                            @foreach ($criteria as $criterion)
                                <th class="num-col" title="{{ $criterion['code'] }} — {{ $criterion['name'] }}: {{ $criterion['description'] ?? '' }}">
                                    {{ $criterion['code'] }}
                                    <span class="th-sub">{{ $shortLabel($criterion) }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($calculation->items as $item)
                            <tr>
                                <td><strong><code>{{ $item->alt_code }}</code></strong></td>
                                <td>
                                    <strong>{{ $item->description }}</strong>
                                    <div style="font-size:11.5px;color:var(--text-secondary);">{{ $item->material_number }}</div>
                                </td>
                                @foreach ($criteria as $criterion)
                                    @php $val = (float) ($item->raw_values[$criterion['code']] ?? 0); @endphp
                                    <td class="num-col">{{ number_format($val, 0, ',', '.') }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Step 2: Normalization Divisors --}}
    <div class="card">
        <div class="card-header">
            <div class="step-heading">
                <span class="step-circle">2</span>
                <div>
                    <h3 class="card-title">Pembagi normalisasi</h3>
                    <div style="font-size:12px;color:var(--text-secondary);">Akar dari jumlah kuadrat tiap kolom kriteria.</div>
                </div>
            </div>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive" style="border:none;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:90px;">Rumus</th>
                            <th>Keterangan</th>
                            @foreach ($criteria as $criterion)
                                <th class="num-col" title="{{ $criterion['code'] }} — {{ $criterion['name'] }}: {{ $criterion['description'] ?? '' }}">
                                    {{ $criterion['code'] }}
                                    <span class="th-sub">{{ $shortLabel($criterion) }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>&Sigma; x&sup2;</strong></td>
                            <td>Jumlah kuadrat kolom</td>
                            @foreach ($criteria as $criterion)
                                @php $sq = (float) ($calculation->sum_squares[$criterion['code']] ?? 0); @endphp
                                <td class="num-col">{{ number_format($sq, 0, ',', '.') }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td><strong>&radic;&Sigma; x&sup2;</strong></td>
                            <td><strong>Pembagi normalisasi</strong></td>
                            @foreach ($criteria as $criterion)
                                @php
                                    $denom = (float) ($calculation->denominators[$criterion['code']] ?? 0);
                                    $isPrice = ($criterion['field_key'] ?? '') === 'unit_price';
                                @endphp
                                <td class="num-col"><strong>{{ number_format($denom, $isPrice ? 2 : 4, '.', ',') }}</strong></td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Step 3: Normalized Matrix --}}
    <div class="card">
        <div class="card-header">
            <div class="step-heading">
                <span class="step-circle">3</span>
                <div>
                    <h3 class="card-title">Matriks ternormalisasi (x*)</h3>
                    <div style="font-size:12px;color:var(--text-secondary);">x* = x dibagi pembagi kolomnya. Rumus: x* = x / &radic;&Sigma; x&sup2;.</div>
                </div>
            </div>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive" style="border:none;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Alt.</th>
                            <th>Sparepart</th>
                            @foreach ($criteria as $criterion)
                                <th class="num-col" title="{{ $criterion['code'] }} — {{ $criterion['name'] }}: {{ $criterion['description'] ?? '' }}">
                                    {{ $criterion['code'] }}
                                    <span class="th-sub">{{ $shortLabel($criterion) }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($calculation->items as $item)
                            <tr>
                                <td><strong><code>{{ $item->alt_code }}</code></strong></td>
                                <td>{{ $item->description }}</td>
                                @foreach ($criteria as $criterion)
                                    <td class="num-col">{{ number_format((float) ($item->normalized_values[$criterion['code']] ?? 0), 4, '.', '') }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Step 4: Weighted Normalized Matrix --}}
    <div class="card">
        <div class="card-header">
            <div class="step-heading">
                <span class="step-circle">4</span>
                <div>
                    <h3 class="card-title">Matriks ternormalisasi terbobot</h3>
                    <div style="font-size:12px;color:var(--text-secondary);">Setiap x* dikali bobot kriterianya (w &times; x*).</div>
                </div>
            </div>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive" style="border:none;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Alt.</th>
                            <th>Sparepart</th>
                            @foreach ($criteria as $criterion)
                                @php $w = rtrim(rtrim(number_format((float) $criterion['weight'], 2, '.', ''), '0'), '.'); @endphp
                                <th class="num-col" title="{{ $criterion['code'] }} — {{ $criterion['name'] }} ({{ $w }}%): {{ $criterion['description'] ?? '' }}">
                                    {{ $criterion['code'] }} (&times;{{ $w }}%)
                                    <span class="th-sub">{{ $shortLabel($criterion) }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($calculation->items as $item)
                            <tr>
                                <td><strong><code>{{ $item->alt_code }}</code></strong></td>
                                <td>{{ $item->description }}</td>
                                @foreach ($criteria as $criterion)
                                    <td class="num-col">{{ number_format((float) ($item->weighted_values[$criterion['code']] ?? 0), 4, '.', '') }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Step 5: Yi Optimization & Ranking --}}
    <div class="card">
        <div class="card-header">
            <div class="step-heading">
                <span class="step-circle">5</span>
                <div>
                    <h3 class="card-title">Nilai optimasi (Yi) dan peringkat</h3>
                    <div style="font-size:12px;color:var(--text-secondary);">
                        Yi = &Sigma; benefit &minus; &Sigma; cost. Yi terbesar = peringkat 1 = paling dahulu dibuatkan PR. Diurutkan dari peringkat 1.
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive" style="border:none;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:70px;">Alt.</th>
                            <th>Sparepart</th>
                            <th class="num-col">&Sigma; benefit ({{ $benefitCodes ?: '-' }})</th>
                            <th class="num-col">&Sigma; cost ({{ $costCodes ?: '-' }})</th>
                            <th class="num-col">Yi</th>
                            <th style="text-align:center;">Peringkat</th>
                            <th style="text-align:center;">Prioritas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($calculation->rankedItems as $item)
                            <tr>
                                <td><strong><code>{{ $item->alt_code }}</code></strong></td>
                                <td>
                                    <strong>{{ $item->description }}</strong>
                                    <div style="font-size:11.5px;color:var(--text-secondary);">Material {{ $item->material_number }}</div>
                                </td>
                                <td class="num-col" style="color:var(--green);font-weight:600;">{{ number_format($item->benefit_sum, 4, '.', '') }}</td>
                                <td class="num-col" style="color:var(--red);font-weight:600;">{{ number_format($item->cost_sum, 4, '.', '') }}</td>
                                <td class="num-col"><strong>{{ number_format($item->yi_score, 4, '.', '') }}</strong></td>
                                <td style="text-align:center;"><strong>{{ $item->rank }}</strong></td>
                                <td style="text-align:center;">
                                    <span class="badge {{ $item->priority->badgeClass() }}">{{ $item->priority->value }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-body" style="border-top:1px solid var(--border-color);display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('results.index', ['calculation' => $calculation->id]) }}" class="btn btn-primary">
                Lihat hasil prioritas
            </a>
            <a href="{{ route('calculations.export', ['calculation' => $calculation->id, 'format' => 'xlsx', 'include_ranking' => 1, 'include_details' => 1]) }}" class="btn btn-outline">
                <i data-lucide="file-spreadsheet" style="width:16px;height:16px;"></i>
                <span>Ekspor langkah perhitungan (Excel)</span>
            </a>
            <a href="{{ route('calculations.export', ['calculation' => $calculation->id, 'format' => 'pdf', 'include_ranking' => 1, 'include_details' => 1]) }}" class="btn btn-outline">
                <i data-lucide="file-text" style="width:16px;height:16px;"></i>
                <span>Ekspor langkah perhitungan (PDF)</span>
            </a>
        </div>
    </div>
@endif
@endsection
