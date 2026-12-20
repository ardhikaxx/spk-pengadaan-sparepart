@extends('layouts.app', ['breadcrumbs' => [['label' => 'Riwayat Perhitungan']]])

@section('title', 'Riwayat Perhitungan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Riwayat Perhitungan</h1>
        <p class="page-subtitle">Hasil perhitungan yang tersimpan, dan ekspor untuk lampiran permintaan pembelian.</p>
    </div>
    <div class="page-actions">
        @can('manage-procurement')
            <form method="POST" action="{{ route('moora.calculate') }}" style="margin:0;">
                @csrf
                <input type="hidden" name="redirect_to" value="history">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="refresh-cw" style="width:16px;height:16px;"></i>
                    <span>Hitung ulang</span>
                </button>
            </form>
        @endcan
    </div>
</div>

{{-- History Table Card --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Riwayat perhitungan MOORA</h3>
            <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">Setiap kali dihitung, hasilnya tersimpan per tanggal.</div>
        </div>
        <span class="badge badge-neutral">{{ $calculations->count() }} riwayat tersimpan</span>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-responsive" style="border:none;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal hitung</th>
                        <th>Dihitung oleh</th>
                        <th class="num-col">Jml sparepart</th>
                        <th>Peringkat 1</th>
                        <th class="num-col">Skor Yi</th>
                        <th style="width:200px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($calculations as $calc)
                        @php
                            $formattedDate = $calc->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y');
                            $formattedTime = $calc->calculated_at->timezone('Asia/Jakarta')->format('H:i');
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $formattedDate }}</strong>
                                <div style="font-size:11.5px;color:var(--text-secondary);">{{ $formattedTime }} WIB</div>
                            </td>
                            <td>{{ $calc->calculated_by_label }}</td>
                            <td class="num-col">{{ $calc->spareparts_count }}</td>
                            <td>
                                <strong>{{ $calc->top_sparepart_name ?? '-' }}</strong>
                                @if ($calc->top_sparepart_code)
                                    <div style="font-size:11.5px;color:var(--text-secondary);">Material {{ $calc->top_sparepart_code }}</div>
                                @endif
                            </td>
                            <td class="num-col"><strong>{{ number_format((float) $calc->top_yi_score, 4, ',', '.') }}</strong></td>
                            <td style="text-align:center;">
                                <div style="display:inline-flex;gap:6px;">
                                    <a href="{{ route('results.index', ['calculation' => $calc->id]) }}" class="btn btn-outline btn-sm">Lihat</a>
                                    <a href="{{ route('moora.index', ['calculation' => $calc->id]) }}" class="btn btn-outline btn-sm">Rincian</a>
                                    <button
                                        type="button"
                                        class="btn btn-outline btn-sm js-select-export"
                                        data-calc-id="{{ $calc->id }}"
                                        data-export-url="{{ route('calculations.export', $calc) }}"
                                        data-calc-date="{{ $formattedDate }}"
                                        style="color:var(--blue-primary);border-color:var(--blue-primary);"
                                    >Ekspor</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:28px;color:var(--text-secondary);">
                                Belum ada riwayat perhitungan MOORA tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Export Configurator Card --}}
@if ($selectedCalculation !== null)
    <div class="card" id="exportCard">
        <div class="card-header">
            <div>
                <h3 class="card-title">Ekspor hasil</h3>
                <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">
                    Unduh laporan dalam format Excel (.xlsx) atau PDF untuk dilampirkan ke permintaan pembelian (PR).
                </div>
            </div>
        </div>
        <div class="card-body">
            <form
                id="exportHistoryForm"
                method="GET"
                action="{{ route('calculations.export', $selectedCalculation) }}"
            >
                <div class="export-grid">
                    <div>
                        <label class="form-label" for="exportCalculationSelect">Riwayat perhitungan</label>
                        <select id="exportCalculationSelect" class="form-control-full">
                            @foreach ($calculations as $calc)
                                @php $dateLabel = $calc->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y'); @endphp
                                <option
                                    value="{{ $calc->id }}"
                                    data-export-url="{{ route('calculations.export', $calc) }}"
                                    data-calc-date="{{ $dateLabel }}"
                                    @selected($calc->id === $selectedCalculation->id)
                                >
                                    {{ $dateLabel }} ({{ $calc->calculated_at->timezone('Asia/Jakarta')->format('H:i') }}) &mdash; #1 {{ $calc->top_sparepart_name ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-hint">Pilih tanggal perhitungan yang ingin diekspor</div>
                    </div>

                    <div>
                        <div class="form-label">Format</div>
                        <div class="option-stack">
                            <label class="option-row">
                                <input type="radio" name="format" value="xlsx" checked>
                                <span>Excel (.xlsx)</span>
                            </label>
                            <label class="option-row">
                                <input type="radio" name="format" value="pdf">
                                <span>PDF (.pdf)</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <div class="form-label">Isi</div>
                        <div class="option-stack">
                            <label class="option-row">
                                <input type="hidden" name="include_ranking" value="0">
                                <input type="checkbox" name="include_ranking" value="1" id="chkIncludeRanking" checked>
                                <span>Tabel peringkat</span>
                            </label>
                            <label class="option-row">
                                <input type="hidden" name="include_details" value="0">
                                <input type="checkbox" name="include_details" value="1" id="chkIncludeDetails" checked>
                                <span>Rincian normalisasi dan pembobotan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div style="margin-top:20px;">
                    <button type="submit" class="btn btn-primary" id="btnExportSubmit">
                        <i data-lucide="download" style="width:16px;height:16px;"></i>
                        <span id="btnExportLabel">
                            Ekspor perhitungan {{ $selectedCalculation->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('exportHistoryForm');
    const select = document.getElementById('exportCalculationSelect');
    const label = document.getElementById('btnExportLabel');
    const chkRanking = document.getElementById('chkIncludeRanking');
    const chkDetails = document.getElementById('chkIncludeDetails');

    const syncExportTarget = (url, dateText) => {
        if (!form || !label) return;
        form.action = url;
        label.textContent = `Ekspor perhitungan ${dateText}`;
    };

    if (select) {
        select.addEventListener('change', () => {
            const opt = select.options[select.selectedIndex];
            syncExportTarget(opt.dataset.exportUrl, opt.dataset.calcDate);
        });
    }

    document.querySelectorAll('.js-select-export').forEach(btn => {
        btn.addEventListener('click', () => {
            if (select) {
                select.value = btn.dataset.calcId;
            }
            syncExportTarget(btn.dataset.exportUrl, btn.dataset.calcDate);
            document.getElementById('exportCard')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    if (form) {
        form.addEventListener('submit', (e) => {
            if (!chkRanking.checked && !chkDetails.checked) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Isi Laporan',
                    text: 'Centang minimal satu isi laporan (Tabel peringkat atau Rincian normalisasi).',
                    confirmButtonColor: '#db5a42'
                });
            }
        });
    }
});
</script>
@endpush
