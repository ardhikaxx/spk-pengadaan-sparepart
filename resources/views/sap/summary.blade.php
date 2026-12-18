@extends('layouts.app', ['breadcrumbs' => [['label' => 'Data SAP'], ['label' => 'Ringkasan Data SAP']]])

@section('title', 'Ringkasan Data SAP')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:10px;">
            <h1 class="page-title" style="margin-bottom:0;">Ringkasan Data SAP</h1>
            <span class="badge badge-success">SAP S/4HANA</span>
        </div>
        <p class="page-subtitle">Ikhtisar data ekstraksi SAP (Material Master, Stock Overview, Consumption, & Purchasing)</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-primary" onclick="Swal.fire('Sinkronisasi SAP', 'Data SAP berhasil dimuat ulang.', 'success')">
            <i data-lucide="refresh-cw" style="width:16px;height:16px;"></i> Sinkronisasi Ulang
        </button>
    </div>
</div>

<div class="grid grid-6" style="margin-bottom:24px;">
    <x-stat-card label="Material Master" value="20" icon="database" meta="ERSA Spareparts" />
    <x-stat-card label="Total Stok Unit" value="238" icon="boxes" color="green" meta="Unrestricted" />
    <x-stat-card label="Transaksi GI" value="8" icon="arrow-up-right" color="yellow" meta="Desember 2026" />
    <x-stat-card label="Purchase Order" value="6" icon="file-text" meta="PO Aktif & Selesai" />
    <x-stat-card label="Jumlah Plant" value="2" icon="factory" meta="PLT-101, PLT-102" />
    <x-stat-card label="Sync Terakhir" value="08:15" icon="clock" meta="18 Des 2026" />
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Status Integrasi SAP</h3>
            <span class="badge badge-success">Terhubung</span>
        </div>
        <div class="card-body">
            <table class="data-table">
                <tbody>
                    <tr><td style="color:var(--text-secondary);">Sumber Data</td><td><strong>SAP S/4HANA PRD</strong></td></tr>
                    <tr><td style="color:var(--text-secondary);">Periode Data</td><td><strong>Desember 2026</strong></td></tr>
                    <tr><td style="color:var(--text-secondary);">Metode Ekstraksi</td><td><strong>RFC / OData Simulation</strong></td></tr>
                    <tr><td style="color:var(--text-secondary);">Akses Cepat</td><td>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                            <a href="{{ route('sap.materials') }}" class="btn btn-outline btn-sm">Material Master</a>
                            <a href="{{ route('sap.stock') }}" class="btn btn-outline btn-sm">Stock Overview</a>
                            <a href="{{ route('sap.consumption') }}" class="btn btn-outline btn-sm">Consumption</a>
                            <a href="{{ route('sap.purchasing') }}" class="btn btn-outline btn-sm">Purchasing</a>
                        </div>
                    </td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Aktivitas Impor Data SAP</h3>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="data-table">
                <thead><tr><th>Waktu</th><th>Modul SAP</th><th>Jumlah</th><th>Status</th></tr></thead>
                <tbody>
                    <tr><td>18 Des 2026, 08:15</td><td>Material Master (MARA/MARC)</td><td>20 Baris</td><td><span class="badge badge-success">Berhasil</span></td></tr>
                    <tr><td>18 Des 2026, 08:15</td><td>Stock Overview (MARD)</td><td>20 Baris</td><td><span class="badge badge-success">Berhasil</span></td></tr>
                    <tr><td>18 Des 2026, 08:14</td><td>Material Consumption (MSEG)</td><td>8 Dokumen</td><td><span class="badge badge-success">Berhasil</span></td></tr>
                    <tr><td>18 Des 2026, 08:14</td><td>Purchasing History (EKKO/EKPO)</td><td>6 PO</td><td><span class="badge badge-success">Berhasil</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
