@extends('layouts.app', ['breadcrumbs' => [['label' => 'Data SAP'], ['label' => 'Material Consumption']]])

@section('title', 'SAP Material Consumption')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:10px;">
            <h1 class="page-title" style="margin-bottom:0;">SAP Material Consumption</h1>
            <span class="badge badge-success">SAP S/4HANA</span>
        </div>
        <p class="page-subtitle">Histori pemakaian material (Goods Issue) dari dokumen MSEG SAP</p>
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-header"><h3 class="card-title">Tren Pemakaian Material (Desember 2026)</h3></div>
    <div class="card-body">
        <canvas id="sapConsChart" height="80"></canvas>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Document No</th>
                        <th>Posting Date</th>
                        <th>Material Number</th>
                        <th>Description</th>
                        <th>Movement Type</th>
                        <th>Quantity</th>
                        <th>Plant</th>
                        <th>Storage Loc</th>
                    </tr>
                </thead>
                <tbody id="consTableBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const rows = window.SPK_DATA.sapConsumption;
    document.getElementById('consTableBody').innerHTML = rows.map(c => `
        <tr>
            <td><code>${c.docNo}</code></td>
            <td>${c.date}</td>
            <td><code>${c.code}</code></td>
            <td><strong>${c.name}</strong></td>
            <td><span class="badge badge-neutral">${c.mvt}</span></td>
            <td><strong>${c.qty} ${c.unit}</strong></td>
            <td>${c.plant}</td>
            <td>${c.loc}</td>
        </tr>
    `).join('');

    new Chart(document.getElementById('sapConsChart'), {
        type: 'bar',
        data: {
            labels: rows.map(r => r.name.substring(0, 18) + '...'),
            datasets: [{ label: 'Qty Pemakaian', data: rows.map(r => r.qty), backgroundColor: '#db5a42', borderRadius: 4 }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
});
</script>
@endpush
