@extends('layouts.app', ['breadcrumbs' => [['label' => 'Hasil Prioritas Pengadaan']]])

@section('title', 'Hasil Prioritas Pengadaan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Hasil Prioritas Pengadaan</h1>
        <p class="page-subtitle">Urutan sparepart yang perlu diprioritaskan, dihitung dengan MOORA dari data SAP dan penilaian kritikalitas.</p>
    </div>
    <div class="page-actions">
        @can('manage-procurement')
            <a href="{{ route('criteria.index') }}" class="btn btn-outline">Ubah bobot</a>
        @endcan
        @if ($calculation !== null)
            <a href="{{ route('moora.index', ['calculation' => $calculation->id]) }}" class="btn btn-outline">Lihat perhitungan</a>
            <a href="{{ route('calculations.export', ['calculation' => $calculation->id, 'format' => 'pdf', 'include_ranking' => 1, 'include_details' => 1]) }}" class="btn btn-outline">
                <i data-lucide="file-text" style="width:16px;height:16px;"></i>
                <span>Ekspor PDF</span>
            </a>
            <a href="{{ route('calculations.export', ['calculation' => $calculation->id, 'format' => 'xlsx', 'include_ranking' => 1, 'include_details' => 1]) }}" class="btn btn-primary">
                <i data-lucide="file-spreadsheet" style="width:16px;height:16px;"></i>
                <span>Ekspor ke Excel</span>
            </a>
        @endif
    </div>
</div>

@if ($isHistorical && $calculation !== null)
    <div class="alert-banner">
        <i data-lucide="history" style="width:18px;height:18px;flex-shrink:0;"></i>
        <div style="flex:1;">
            Menampilkan hasil riwayat tanggal
            <strong>{{ $calculation->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</strong>
            (oleh {{ $calculation->calculated_by_label }}).
        </div>
        <a href="{{ route('results.index') }}" class="btn btn-outline btn-sm">Lihat Terbaru</a>
    </div>
@endif

@if ($calculation === null)
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <i data-lucide="bar-chart-2" style="width:36px;height:36px;color:var(--text-secondary);"></i>
                <h4>Belum ada hasil prioritas pengadaan</h4>
                <p>Perhitungan MOORA belum pernah dijalankan.</p>
                @can('manage-procurement')
                    <form method="POST" action="{{ route('moora.calculate') }}" style="margin-top:16px;">
                        @csrf
                        <input type="hidden" name="redirect_to" value="results">
                        <button type="submit" class="btn btn-primary">Hitung Prioritas MOORA</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
@else
    @php $criteria = $calculation->criteria_snapshot; @endphp

    <div class="results-split-grid">
        {{-- Left Card: Priority Ranking Table --}}
        <div class="card" style="margin-bottom:0;">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Urutan prioritas pengadaan</h3>
                    <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">
                        Tanggal hitung: {{ $calculation->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <span class="badge badge-neutral">Yi = &Sigma; benefit &minus; &Sigma; cost</span>
                    <select id="priorityFilter" class="form-select" style="padding:5px 10px;font-size:12.5px;">
                        <option value="">Semua Prioritas</option>
                        <option value="Tinggi">Prioritas Tinggi</option>
                        <option value="Sedang">Prioritas Sedang</option>
                        <option value="Rendah">Prioritas Rendah</option>
                    </select>
                </div>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-responsive" style="border:none;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:90px;">Peringkat</th>
                                <th>Sparepart</th>
                                <th class="num-col" style="width:120px;">Skor Yi</th>
                                <th style="width:120px;text-align:center;">Prioritas</th>
                            </tr>
                        </thead>
                        <tbody id="rankingTableBody">
                            @foreach ($calculation->rankedItems as $item)
                                <tr data-priority="{{ $item->priority->value }}">
                                    <td>
                                        <span class="priority-rank-num {{ $item->rank === 1 ? 'top-one' : '' }}">{{ $item->rank }}</span>
                                    </td>
                                    <td>
                                        <div style="font-weight:700;color:var(--text-primary);">{{ $item->description }}</div>
                                        <div style="font-size:12px;color:var(--text-secondary);">
                                            Material {{ $item->material_number }} &bull; {{ $item->alt_code }}
                                            &bull; Stok {{ $item->current_stock }} / ROP {{ $item->rop }} (Selisih {{ $item->rop_gap }})
                                        </div>
                                    </td>
                                    <td class="num-col">
                                        <strong style="font-size:14px;">{{ number_format($item->yi_score, 4, '.', '') }}</strong>
                                    </td>
                                    <td style="text-align:center;">
                                        <span class="badge {{ $item->priority->badgeClass() }}">{{ $item->priority->value }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Card: Interactive Calculation Step Breakdown --}}
        <div class="card" style="margin-bottom:0;">
            <div class="card-header">
                <div>
                    <h3 class="card-title" id="detailPanelTitle">Rincian: matriks ternormalisasi</h3>
                    <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;" id="detailPanelSubtitle">
                        Nilai xij dibagi akar jumlah kuadrat kolomnya.
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="step-pills" id="detailStepPills">
                    <button type="button" class="step-pill-btn" data-panel="raw" data-title="Rincian: matriks keputusan" data-subtitle="Nilai awal tiap sparepart per kriteria.">
                        <span class="pill-num">1</span> Matriks keputusan
                    </button>
                    <button type="button" class="step-pill-btn active" data-panel="normalized" data-title="Rincian: matriks ternormalisasi" data-subtitle="Nilai xij dibagi akar jumlah kuadrat kolomnya.">
                        <span class="pill-num">2</span> Normalisasi
                    </button>
                    <button type="button" class="step-pill-btn" data-panel="weighted" data-title="Rincian: matriks terbobot" data-subtitle="Setiap x* dikalikan bobot kriteria (w × x*).">
                        <span class="pill-num">3</span> Pembobotan
                    </button>
                    <button type="button" class="step-pill-btn" data-panel="optimization" data-title="Rincian: benefit − cost" data-subtitle="Selisih total benefit dan total cost (Yi).">
                        <span class="pill-num">4</span> Benefit &minus; cost
                    </button>
                </div>

                {{-- Panel 1: Raw --}}
                <div class="js-detail-panel" data-panel-id="raw" style="display:none;">
                    <div class="table-responsive">
                        <table class="data-table compact-table">
                            <thead>
                                <tr>
                                    <th>Alt.</th>
                                    @foreach ($criteria as $c)
                                        <th class="num-col" title="{{ $c['code'] }} — {{ $c['name'] }}: {{ $c['description'] ?? '' }}">{{ $c['code'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($calculation->rankedItems as $item)
                                    <tr>
                                        <td><strong>{{ $item->alt_code }}</strong></td>
                                        @foreach ($criteria as $c)
                                            <td class="num-col">{{ number_format((float) ($item->raw_values[$c['code']] ?? 0), 0, ',', '.') }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Panel 2: Normalized (Default Active) --}}
                <div class="js-detail-panel" data-panel-id="normalized">
                    <div class="table-responsive">
                        <table class="data-table compact-table">
                            <thead>
                                <tr>
                                    <th>Alt.</th>
                                    @foreach ($criteria as $c)
                                        <th class="num-col" title="{{ $c['code'] }} — {{ $c['name'] }}: {{ $c['description'] ?? '' }}">
                                            {{ $c['code'] }}
                                            @if (($c['type'] ?? '') === 'cost')
                                                <div style="font-size:10px;text-transform:none;font-weight:500;">(cost)</div>
                                            @endif
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($calculation->rankedItems as $item)
                                    <tr>
                                        <td><strong>{{ $item->alt_code }}</strong></td>
                                        @foreach ($criteria as $c)
                                            <td class="num-col">{{ number_format((float) ($item->normalized_values[$c['code']] ?? 0), 4, '.', '') }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Panel 3: Weighted --}}
                <div class="js-detail-panel" data-panel-id="weighted" style="display:none;">
                    <div class="table-responsive">
                        <table class="data-table compact-table">
                            <thead>
                                <tr>
                                    <th>Alt.</th>
                                    @foreach ($criteria as $c)
                                        <th class="num-col" title="{{ $c['code'] }} — {{ $c['name'] }}: {{ $c['description'] ?? '' }}">{{ $c['code'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($calculation->rankedItems as $item)
                                    <tr>
                                        <td><strong>{{ $item->alt_code }}</strong></td>
                                        @foreach ($criteria as $c)
                                            <td class="num-col">{{ number_format((float) ($item->weighted_values[$c['code']] ?? 0), 4, '.', '') }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Panel 4: Benefit - Cost --}}
                <div class="js-detail-panel" data-panel-id="optimization" style="display:none;">
                    <div class="table-responsive">
                        <table class="data-table compact-table">
                            <thead>
                                <tr>
                                    <th>Alt.</th>
                                    <th class="num-col">&Sigma; Benefit</th>
                                    <th class="num-col">&Sigma; Cost</th>
                                    <th class="num-col">Yi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($calculation->rankedItems as $item)
                                    <tr>
                                        <td><strong>{{ $item->alt_code }}</strong></td>
                                        <td class="num-col" style="color:var(--green);">{{ number_format($item->benefit_sum, 4, '.', '') }}</td>
                                        <td class="num-col" style="color:var(--red);">{{ number_format($item->cost_sum, 4, '.', '') }}</td>
                                        <td class="num-col"><strong>{{ number_format($item->yi_score, 4, '.', '') }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Compact Legend C1-C5 --}}
                <div class="criteria-legend">
                    <div class="criteria-legend-title">Keterangan Kriteria (C1&ndash;C5)</div>
                    <div class="criteria-legend-list">
                        @foreach ($criteria as $c)
                            @php
                                $isBenefit = ($c['type'] ?? 'benefit') === 'benefit';
                                $w = rtrim(rtrim(number_format((float) $c['weight'], 2, '.', ''), '0'), '.');
                            @endphp
                            <div class="criteria-legend-item">
                                <div>
                                    <span class="criteria-legend-code">{{ $c['code'] }}</span>
                                    <strong>{{ $c['name'] }}</strong>
                                    @if (! empty($c['description']))
                                        <span style="color:var(--text-secondary);"> &mdash; {{ $c['description'] }}</span>
                                    @endif
                                </div>
                                <span style="white-space:nowrap;color:var(--text-secondary);font-size:11.5px;">
                                    {{ $isBenefit ? 'Benefit' : 'Cost' }} &middot; <strong>{{ $w }}%</strong>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div style="margin-top:14px;">
                    <a href="{{ route('moora.index', ['calculation' => $calculation->id]) }}" style="font-size:12.5px;font-weight:600;">
                        Lihat langkah lengkap 1&ndash;5 &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterEl = document.getElementById('priorityFilter');
    if (filterEl) {
        filterEl.addEventListener('change', () => {
            const selected = filterEl.value;
            document.querySelectorAll('#rankingTableBody tr').forEach(row => {
                row.style.display = (!selected || row.dataset.priority === selected) ? '' : 'none';
            });
        });
    }

    const pills = document.querySelectorAll('#detailStepPills .step-pill-btn');
    const panels = document.querySelectorAll('.js-detail-panel');
    const titleEl = document.getElementById('detailPanelTitle');
    const subtitleEl = document.getElementById('detailPanelSubtitle');

    pills.forEach(pill => {
        pill.addEventListener('click', () => {
            const target = pill.dataset.panel;
            pills.forEach(p => p.classList.toggle('active', p === pill));
            panels.forEach(panel => {
                panel.style.display = panel.dataset.panelId === target ? 'block' : 'none';
            });
            if (titleEl) titleEl.textContent = pill.dataset.title;
            if (subtitleEl) subtitleEl.textContent = pill.dataset.subtitle;
        });
    });
});
</script>
@endpush
