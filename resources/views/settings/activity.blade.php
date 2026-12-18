@extends('layouts.app', ['breadcrumbs' => [['label' => 'Pengaturan'], ['label' => 'Aktivitas Sistem']]])

@section('title', 'Aktivitas Sistem')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Log Aktivitas &amp; Notifikasi</h1>
        <p class="page-subtitle">Catatan aktivitas pengguna dan sinkronisasi sistem</p>
    </div>
</div>
<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead><tr><th>Waktu</th><th>Pengguna</th><th>Modul</th><th>Aktivitas</th></tr></thead>
            <tbody id="actTableBody"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('actTableBody').innerHTML = window.SPK_DATA.activities.map(a => `
        <tr><td>${a.time}</td><td><strong>${a.user}</strong></td><td><span class="badge badge-info">${a.module}</span></td><td>${a.action}</td></tr>
    `).join('');
});
</script>
@endpush
