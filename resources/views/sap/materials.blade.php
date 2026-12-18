@extends('layouts.app', ['breadcrumbs' => [['label' => 'Data SAP'], ['label' => 'Material Master']]])

@section('title', 'SAP Material Master')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:10px;">
            <h1 class="page-title" style="margin-bottom:0;">SAP Material Master</h1>
            <span class="badge badge-success">SAP S/4HANA</span>
        </div>
        <p class="page-subtitle">Daftar material sparepart dari tabel MARA/MARC SAP</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-toolbar">
            <div class="toolbar-group">
                <div class="search-box">
                    <i data-lucide="search"></i>
                    <input type="text" id="mmSearch" placeholder="Cari Material Number atau Deskripsi...">
                </div>
                <select id="mmPlant" class="form-select">
                    <option value="">Semua Plant</option>
                    <option value="PLT-101">PLT-101</option>
                    <option value="PLT-102">PLT-102</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Material Number</th>
                        <th>Material Description</th>
                        <th>Type</th>
                        <th>Material Group</th>
                        <th>Base Unit</th>
                        <th>Plant</th>
                        <th>Storage Loc</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="mmTableBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const render = () => {
        const q = document.getElementById('mmSearch').value.toLowerCase();
        const plant = document.getElementById('mmPlant').value;
        const rows = window.SPK_DATA.spareparts.filter(s =>
            (s.code.toLowerCase().includes(q) || s.name.toLowerCase().includes(q)) &&
            (!plant || s.plant === plant)
        );
        document.getElementById('mmTableBody').innerHTML = rows.map(s => `
            <tr>
                <td><code>${s.code}</code></td>
                <td><strong>${s.name}</strong></td>
                <td>ERSA</td>
                <td>${s.category}</td>
                <td>${s.unit}</td>
                <td>${s.plant}</td>
                <td>${s.location}</td>
                <td><span class="badge badge-${s.status === 'Aktif' ? 'success' : 'neutral'}">${s.status}</span></td>
                <td><a href="{{ url('/master/spareparts') }}/${s.code}" class="btn btn-outline btn-sm">Detail</a></td>
            </tr>
        `).join('');
    };
    document.getElementById('mmSearch').addEventListener('input', render);
    document.getElementById('mmPlant').addEventListener('change', render);
    render();
});
</script>
@endpush
