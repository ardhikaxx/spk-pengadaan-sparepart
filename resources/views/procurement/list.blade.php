@extends('layouts.app', ['breadcrumbs' => [['label' => 'Pengadaan Sparepart'], ['label' => 'Daftar Pengadaan']]])

@section('title', 'Daftar Pengadaan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Daftar Pengajuan Pengadaan</h1>
        <p class="page-subtitle">Daftar dokumen pengajuan pengadaan sparepart berdasarkan rekomendasi MOORA</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('procurement.recommendations') }}" class="btn btn-primary">+ Buat dari Rekomendasi</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No Pengajuan</th>
                        <th>Tanggal</th>
                        <th>Plant</th>
                        <th>Jumlah Item</th>
                        <th>Estimasi Anggaran</th>
                        <th>Pengaju</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="prListBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const badgeMap = { 'Draft': 'neutral', 'Menunggu Persetujuan': 'warning', 'Disetujui': 'info', 'Ditolak': 'danger', 'Selesai': 'success' };
    document.getElementById('prListBody').innerHTML = window.SPK_DATA.procurements.map(p => `
        <tr>
            <td><strong><code>${p.id}</code></strong></td>
            <td>${p.date}</td>
            <td>${p.plant}</td>
            <td>${p.itemsCount} Item</td>
            <td><strong>${formatIDR(p.totalBudget)}</strong></td>
            <td>${p.requester}</td>
            <td><span class="badge badge-${badgeMap[p.status] || 'info'}">${p.status}</span></td>
            <td>
                <div style="display:flex;gap:6px;">
                    <a href="{{ url('/procurement/detail') }}/${p.id}" class="btn btn-outline btn-sm">Detail</a>
                    <button type="button" class="btn btn-outline btn-sm" onclick="window.print()">Cetak</button>
                </div>
            </td>
        </tr>
    `).join('');
});
</script>
@endpush
