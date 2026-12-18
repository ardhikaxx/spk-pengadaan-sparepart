@extends('layouts.app', ['breadcrumbs' => [['label' => 'Pengaturan'], ['label' => 'Konfigurasi Sistem']]])

@section('title', 'Konfigurasi Sistem')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Konfigurasi Sistem &amp; Integrasi SAP</h1>
        <p class="page-subtitle">Pengaturan parameter MOORA dan koneksi SAP S/4HANA</p>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Parameter Aplikasi &amp; MOORA</h3></div>
        <div class="card-body">
            <div class="form-group"><label class="form-label">Nama Aplikasi</label><input type="text" class="form-control-full" value="SPK PRIORITY PROCUREMENT"></div>
            <div class="form-group"><label class="form-label">Periode Analisis Aktif</label><input type="text" class="form-control-full" value="Desember 2026"></div>
            <div class="grid grid-2">
                <div class="form-group"><label class="form-label">Ambang Prioritas Tinggi (Yi &ge;)</label><input type="number" step="0.01" class="form-control-full" value="0.12"></div>
                <div class="form-group"><label class="form-label">Jumlah Desimal MOORA</label><input type="number" class="form-control-full" value="4"></div>
            </div>
            <button type="button" class="btn btn-primary" onclick="Swal.fire('Tersimpan', 'Konfigurasi sistem disimpan.', 'success')">Simpan Konfigurasi</button>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Konfigurasi Koneksi SAP</h3>
            <span class="badge badge-success">Terhubung</span>
        </div>
        <div class="card-body">
            <div class="grid grid-2">
                <div class="form-group"><label class="form-label">SAP System ID</label><input type="text" class="form-control-full" value="PRD"></div>
                <div class="form-group"><label class="form-label">Client</label><input type="text" class="form-control-full" value="300"></div>
                <div class="form-group"><label class="form-label">Application Server Host</label><input type="text" class="form-control-full" value="sap-prd.internal.local"></div>
                <div class="form-group"><label class="form-label">System Number</label><input type="text" class="form-control-full" value="00"></div>
            </div>
            <button type="button" class="btn btn-navy" id="btnTestSap">Uji Koneksi SAP</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('btnTestSap').addEventListener('click', () => {
    Swal.fire({
        icon: 'success',
        title: 'Koneksi SAP Berhasil',
        text: 'Terhubung ke SAP System PRD (Client 300) dalam 42ms.',
        confirmButtonColor: '#2563A6'
    });
});
</script>
@endpush
