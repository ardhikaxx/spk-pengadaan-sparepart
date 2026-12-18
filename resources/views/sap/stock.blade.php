@extends('layouts.app', ['breadcrumbs' => [['label' => 'Data SAP'], ['label' => 'Stock Overview']]])

@section('title', 'SAP Stock Overview')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:10px;">
            <h1 class="page-title" style="margin-bottom:0;">SAP Stock Overview (MMBE)</h1>
            <span class="badge badge-success">SAP S/4HANA</span>
        </div>
        <p class="page-subtitle">Monitoring persediaan material: Unrestricted, Quality Inspection, Blocked, dan In Transit</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-toolbar">
            <div class="toolbar-group">
                <div class="search-box">
                    <i data-lucide="search"></i>
                    <input type="text" id="stSearch" placeholder="Cari material...">
                </div>
                <select id="stStatusFilter" class="form-select">
                    <option value="">Semua Status Stok</option>
                    <option value="Aman">Aman</option>
                    <option value="Menipis">Menipis</option>
                    <option value="Kritis">Kritis</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Material Number</th>
                        <th>Description</th>
                        <th>Plant</th>
                        <th>SLoc</th>
                        <th>Unrestricted</th>
                        <th>Quality Insp.</th>
                        <th>Blocked</th>
                        <th>In Transit</th>
                        <th>Total Stock</th>
                        <th>Status Stok</th>
                    </tr>
                </thead>
                <tbody id="stTableBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const render = () => {
        const q = document.getElementById('stSearch').value.toLowerCase();
        const stF = document.getElementById('stStatusFilter').value;
        const rows = window.SPK_DATA.spareparts.filter(s => {
            const st = getStockStatus(s.currentStock, s.minStock).label;
            return (s.code.toLowerCase().includes(q) || s.name.toLowerCase().includes(q)) && (!stF || st === stF);
        });
        document.getElementById('stTableBody').innerHTML = rows.map(s => {
            const st = getStockStatus(s.currentStock, s.minStock);
            const total = s.currentStock + s.qiStock + s.blockedStock;
            return `
                <tr>
                    <td><code>${s.code}</code></td>
                    <td><strong>${s.name}</strong></td>
                    <td>${s.plant}</td>
                    <td>${s.location}</td>
                    <td><strong>${s.currentStock}</strong> ${s.unit}</td>
                    <td>${s.qiStock}</td>
                    <td>${s.blockedStock}</td>
                    <td>${s.transitStock}</td>
                    <td><strong>${total}</strong> ${s.unit}</td>
                    <td><span class="badge badge-${st.badge}">${st.label}</span></td>
                </tr>
            `;
        }).join('');
    };
    document.getElementById('stSearch').addEventListener('input', render);
    document.getElementById('stStatusFilter').addEventListener('change', render);
    render();
});
</script>
@endpush
