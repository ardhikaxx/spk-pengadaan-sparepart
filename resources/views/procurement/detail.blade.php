@extends('layouts.app', ['breadcrumbs' => [
    ['label' => 'Pengadaan Sparepart'],
    ['label' => 'Daftar Pengadaan', 'url' => route('procurement.list')],
    ['label' => 'Detail Pengadaan']
]])

@section('title', 'Detail Pengadaan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Detail Pengajuan: {{ $id ?? 'PR-2026-1201' }}</h1>
        <p class="page-subtitle">Rincian item pengajuan pengadaan sparepart</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('procurement.list') }}" class="btn btn-outline">Kembali</a>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Dokumen</button>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Rincian Sparepart Diajukan</h3></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Kode Material</th><th>Nama Sparepart</th><th>Rank MOORA</th><th>Stok</th><th>Qty Diajukan</th><th>Harga Satuan</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    <tr><td><code>MAT-10004521</code></td><td>Bearing SKF 6308-2RS1</td><td>#1</td><td>6 PCS</td><td>25 PCS</td><td>Rp 485.000</td><td><strong>Rp 12.125.000</strong></td></tr>
                    <tr><td><code>MAT-10004522</code></td><td>Mechanical Seal Burgmann MG12</td><td>#2</td><td>3 SET</td><td>12 SET</td><td>Rp 2.450.000</td><td><strong>Rp 29.400.000</strong></td></tr>
                    <tr><td><code>MAT-10004523</code></td><td>Hydraulic Pump Rexroth A10VSO</td><td>#3</td><td>1 UNIT</td><td>1 UNIT</td><td>Rp 18.500.000</td><td><strong>Rp 18.500.000</strong></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
