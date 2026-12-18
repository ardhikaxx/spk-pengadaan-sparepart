@extends('layouts.app', ['breadcrumbs' => [['label' => 'Pengadaan Sparepart'], ['label' => 'Riwayat Pengadaan']]])

@section('title', 'Riwayat Pengadaan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Riwayat Pengadaan</h1>
        <p class="page-subtitle">Arsip pengajuan pengadaan sparepart yang telah selesai atau diproses</p>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>No Pengajuan</th><th>Tanggal</th><th>Plant</th><th>Total Anggaran</th><th>Pengaju</th><th>Status</th></tr></thead>
                <tbody>
                    <tr><td><code>PR-2026-1108</code></td><td>2026-11-25</td><td>PLT-101</td><td><strong>Rp 29.450.000</strong></td><td>Andi Rahmat</td><td><span class="badge badge-success">Selesai</span></td></tr>
                    <tr><td><code>PR-2026-1015</code></td><td>2026-10-18</td><td>PLT-102</td><td><strong>Rp 41.200.000</strong></td><td>Budi Santoso</td><td><span class="badge badge-success">Selesai</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
