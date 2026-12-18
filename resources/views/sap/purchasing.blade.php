@extends('layouts.app', ['breadcrumbs' => [['label' => 'Data SAP'], ['label' => 'Purchasing History']]])

@section('title', 'SAP Purchasing History')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:10px;">
            <h1 class="page-title" style="margin-bottom:0;">SAP Purchasing History</h1>
            <span class="badge badge-success">SAP S/4HANA</span>
        </div>
        <p class="page-subtitle">Histori Purchase Order (PO) sparepart dari tabel EKKO/EKPO SAP</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>PO Number</th>
                        <th>Vendor</th>
                        <th>Material</th>
                        <th>PO Date</th>
                        <th>Delivery Date</th>
                        <th>Ordered / Recv</th>
                        <th>Net Price</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="poTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="poDetailModal" title="Detail Purchase Order (SAP)">
    <div id="poDetailContent"></div>
    <x-slot:footer>
        <button type="button" class="btn btn-outline" data-modal-close>Tutup</button>
    </x-slot:footer>
</x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const pos = window.SPK_DATA.sapPurchasing;
    document.getElementById('poTableBody').innerHTML = pos.map(p => {
        const cls = p.status === 'Completed' ? 'success' : (p.status === 'Partial Delivery' ? 'warning' : 'info');
        return `
            <tr>
                <td><code>${p.poNo}</code></td>
                <td>${p.vendor}</td>
                <td><code>${p.code}</code><br><small>${p.name}</small></td>
                <td>${p.poDate}</td>
                <td>${p.delivDate}</td>
                <td>${p.ordQty} / ${p.recQty}</td>
                <td>${formatIDR(p.netPrice)}</td>
                <td><span class="badge badge-${cls}">${p.status}</span></td>
                <td><button type="button" class="btn btn-outline btn-sm" onclick="viewPo('${p.poNo}')">Detail</button></td>
            </tr>
        `;
    }).join('');

    window.viewPo = (poNo) => {
        const p = pos.find(x => x.poNo === poNo);
        if (!p) return;
        document.getElementById('poDetailContent').innerHTML = `
            <table class="data-table">
                <tbody>
                    <tr><td>PO Number</td><td><strong>${p.poNo}</strong></td></tr>
                    <tr><td>Vendor</td><td><strong>${p.vendor}</strong></td></tr>
                    <tr><td>Material</td><td>${p.code} - ${p.name}</td></tr>
                    <tr><td>PO Date / Delivery Date</td><td>${p.poDate} / ${p.delivDate}</td></tr>
                    <tr><td>Ordered / Received Qty</td><td>${p.ordQty} / ${p.recQty}</td></tr>
                    <tr><td>Net Price</td><td>${formatIDR(p.netPrice)} (${p.currency})</td></tr>
                    <tr><td>Total PO Value</td><td><strong>${formatIDR(p.netPrice * p.ordQty)}</strong></td></tr>
                    <tr><td>Status</td><td><span class="badge badge-info">${p.status}</span></td></tr>
                </tbody>
            </table>
        `;
        openModal('poDetailModal');
    };
});
</script>
@endpush
