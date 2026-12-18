@extends('layouts.app', ['breadcrumbs' => [['label' => 'Laporan'], ['label' => 'Laporan Hasil MOORA']]])

@section('title', 'Laporan Hasil MOORA')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Laporan Hasil Perhitungan MOORA</h1>
        <p class="page-subtitle">Dokumentasi resmi hasil perhitungan dan pemeringkatan prioritas pengadaan</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-outline" onclick="simulateExport('PDF', 'Laporan Hasil MOORA')">Export PDF</button>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Laporan</button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="report-print-header" style="border-bottom:2px solid var(--navy-dark);padding-bottom:14px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <h2 style="font-size:18px;font-weight:700;">SPK PRIORITY PROCUREMENT</h2>
                <div style="font-size:12.5px;color:var(--text-secondary);">PT Industri Manufaktur Nusantara &bull; Periode Desember 2026</div>
            </div>
            <div style="text-align:right;font-size:12px;color:var(--text-secondary);">
                <div>Tanggal Cetak: 18 Des 2026</div>
                <div>Metode: MOORA</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Rank</th><th>Kode</th><th>Nama Sparepart</th><th>Benefit</th><th>Cost</th><th>Nilai Y<sub>i</sub></th><th>Prioritas</th></tr>
                </thead>
                <tbody id="repMooraBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const res = window.MOORA.calculate().ranked;
    document.getElementById('repMooraBody').innerHTML = res.map(r => `
        <tr>
            <td><strong>#${r.rank}</strong></td>
            <td><code>${r.materialCode}</code></td>
            <td>${r.name}</td>
            <td>+${r.benefitSum.toFixed(4)}</td>
            <td>-${r.costSum.toFixed(4)}</td>
            <td><strong>${r.yi.toFixed(4)}</strong></td>
            <td>${r.priority}</td>
        </tr>
    `).join('');
});
</script>
@endpush
