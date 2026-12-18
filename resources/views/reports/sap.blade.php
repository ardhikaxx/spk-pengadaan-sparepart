@extends('layouts.app', ['breadcrumbs' => [['label' => 'Laporan'], ['label' => 'Laporan Data SAP']]])

@section('title', 'Laporan Data SAP')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Laporan Data SAP</h1>
        <p class="page-subtitle">Ringkasan kondisi material dan stok SAP per Desember 2026</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Laporan</button>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Material</th><th>Deskripsi</th><th>Plant</th><th>Unrestricted</th><th>Min Stock</th><th>Status</th></tr></thead>
                <tbody id="repSapBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('repSapBody').innerHTML = window.SPK_DATA.spareparts.map(s => {
        const st = getStockStatus(s.currentStock, s.minStock);
        return `<tr><td><code>${s.code}</code></td><td>${s.name}</td><td>${s.plant}</td><td>${s.currentStock} ${s.unit}</td><td>${s.minStock} ${s.unit}</td><td>${st.label}</td></tr>`;
    }).join('');
});
</script>
@endpush
