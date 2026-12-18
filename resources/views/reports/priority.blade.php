@extends('layouts.app', ['breadcrumbs' => [['label' => 'Laporan'], ['label' => 'Laporan Prioritas Sparepart']]])

@section('title', 'Laporan Prioritas Sparepart')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Laporan Prioritas Pengadaan Sparepart</h1>
        <p class="page-subtitle">Daftar sparepart prioritas pengadaan beserta estimasi anggaran</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-outline" onclick="simulateExport('Excel', 'Laporan Prioritas Sparepart')">Export Excel</button>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Laporan</button>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Rank</th><th>Kode</th><th>Nama Sparepart</th><th>Stok</th><th>Kebutuhan</th><th>Estimasi Biaya</th><th>Prioritas</th></tr></thead>
                <tbody id="repPrioBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const res = window.MOORA.calculate().ranked;
    document.getElementById('repPrioBody').innerHTML = res.map(r => `
        <tr>
            <td>#${r.rank}</td>
            <td><code>${r.materialCode}</code></td>
            <td>${r.name}</td>
            <td>${r.currentStock} ${r.unit}</td>
            <td>${r.neededQty} ${r.unit}</td>
            <td>${formatIDR(r.price * r.neededQty)}</td>
            <td><strong>${r.priority}</strong></td>
        </tr>
    `).join('');
});
</script>
@endpush
