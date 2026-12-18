@extends('layouts.app', ['breadcrumbs' => [
    ['label' => 'Master Data'],
    ['label' => 'Data Sparepart', 'url' => route('master.spareparts')],
    ['label' => 'Detail Sparepart']
]])

@section('title', 'Detail Sparepart')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
            <h1 class="page-title" id="detName" style="margin-bottom:0;">Loading...</h1>
            <span class="badge badge-success" id="detStatus">Aktif</span>
        </div>
        <p class="page-subtitle"><code id="detCode">-</code> &bull; Kategori: <strong id="detCategory">-</strong></p>
    </div>
    <div class="page-actions">
        <a href="{{ route('master.spareparts') }}" class="btn btn-outline">Kembali</a>
        <a href="{{ route('procurement.recommendations') }}" class="btn btn-primary">Ajukan Pengadaan</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="tabs-nav">
            <button type="button" class="tab-btn active" data-tab="tabInfo">Informasi Material</button>
            <button type="button" class="tab-btn" data-tab="tabStock">Ketersediaan Stok</button>
            <button type="button" class="tab-btn" data-tab="tabConsumption">Histori Konsumsi</button>
            <button type="button" class="tab-btn" data-tab="tabPurchasing">Histori Pengadaan</button>
            <button type="button" class="tab-btn" data-tab="tabMoora">Analisis Prioritas MOORA</button>
        </div>

        <div class="tab-pane active" id="tabInfo">
            <div class="grid grid-3" id="matInfoGrid"></div>
        </div>

        <div class="tab-pane" id="tabStock">
            <div class="grid grid-4" id="stockCardsGrid" style="margin-bottom:16px;"></div>
            <div class="alert-banner">
                <i data-lucide="info" style="width:18px;height:18px;"></i>
                <span>Data stok bersumber dari SAP Stock Overview (MMBE) per 18 Desember 2026.</span>
            </div>
        </div>

        <div class="tab-pane" id="tabConsumption">
            <h4 style="margin-bottom:12px;">Grafik Konsumsi Material 12 Bulan Terakhir</h4>
            <canvas id="detConsumptionChart" height="90" style="margin-bottom:20px;"></canvas>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>No Dokumen</th><th>Tanggal</th><th>Movement Type</th><th>Qty</th><th>Plant</th><th>Lokasi</th></tr>
                    </thead>
                    <tbody id="detConsTable"></tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane" id="tabPurchasing">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>No PO</th><th>Vendor</th><th>Tanggal PO</th><th>Ordered</th><th>Received</th><th>Harga Satuan</th><th>Status</th></tr>
                    </thead>
                    <tbody id="detPoTable"></tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane" id="tabMoora">
            <div id="detMooraBox"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const code = "{{ $code ?? 'MAT-10004521' }}";
    const sp = window.SPK_DATA.spareparts.find(s => s.code === code) || window.SPK_DATA.spareparts[0];
    const mooraRes = window.MOORA.calculate().ranked.find(r => r.materialCode === sp.code);

    document.getElementById('detName').textContent = sp.name;
    document.getElementById('detCode').textContent = sp.code;
    document.getElementById('detCategory').textContent = sp.category;
    document.getElementById('detStatus').textContent = sp.status;

    const infoItems = [
        ['Material Code', sp.code],
        ['Material Description', sp.name],
        ['Material Type', 'ERSA (Spare Parts)'],
        ['Material Group', sp.category],
        ['Base Unit of Measure', sp.unit],
        ['Plant', sp.plant],
        ['Storage Location', sp.location],
        ['Minimum / Maximum Stock', `${sp.minStock} / ${sp.maxStock} ${sp.unit}`],
        ['Valuation Class', '3040 (Spareparts & Consumables)'],
        ['Estimasi Harga Satuan', formatIDR(sp.price)],
        ['Lead Time Vendor', `${sp.leadTimeDays} Hari`],
        ['Spesifikasi', sp.spec]
    ];
    document.getElementById('matInfoGrid').innerHTML = infoItems.map(([k, v]) => `
        <div style="padding:12px;border:1px solid var(--border-color);border-radius:var(--radius-sm);">
            <div style="font-size:12px;color:var(--text-secondary);">${k}</div>
            <div style="font-weight:600;margin-top:2px;">${v}</div>
        </div>
    `).join('');

    const totalStock = sp.currentStock + sp.qiStock + sp.blockedStock;
    document.getElementById('stockCardsGrid').innerHTML = [
        ['Total Stock', totalStock, 'info'],
        ['Unrestricted Stock', sp.currentStock, 'success'],
        ['Quality Inspection', sp.qiStock, 'warning'],
        ['Blocked / In Transit', `${sp.blockedStock} / ${sp.transitStock}`, 'neutral']
    ].map(([lbl, val, cls]) => `
        <div class="stat-card">
            <div class="stat-label">${lbl}</div>
            <div class="stat-value">${val} <span style="font-size:13px;font-weight:500;">${sp.unit}</span></div>
        </div>
    `).join('');

    new Chart(document.getElementById('detConsumptionChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: `Pemakaian (${sp.unit})`,
                data: [3, 5, 4, 6, 4, 7, 5, 8, 6, 7, 9, sp.demand],
                backgroundColor: '#2563A6',
                borderRadius: 4
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    const consRows = window.SPK_DATA.sapConsumption.filter(c => c.code === sp.code);
    document.getElementById('detConsTable').innerHTML = consRows.map(c => `
        <tr><td><code>${c.docNo}</code></td><td>${c.date}</td><td>${c.mvt}</td><td>${c.qty} ${c.unit}</td><td>${c.plant}</td><td>${c.loc}</td></tr>
    `).join('') || '<tr><td colspan="6" style="text-align:center;color:var(--text-secondary);">Belum ada transaksi bulan ini.</td></tr>';

    const poRows = window.SPK_DATA.sapPurchasing.filter(p => p.code === sp.code);
    document.getElementById('detPoTable').innerHTML = poRows.map(p => `
        <tr><td><code>${p.poNo}</code></td><td>${p.vendor}</td><td>${p.poDate}</td><td>${p.ordQty}</td><td>${p.recQty}</td><td>${formatIDR(p.netPrice)}</td><td><span class="badge badge-info">${p.status}</span></td></tr>
    `).join('') || '<tr><td colspan="7" style="text-align:center;color:var(--text-secondary);">Belum ada histori PO terbaru.</td></tr>';

    if (mooraRes) {
        document.getElementById('detMooraBox').innerHTML = `
            <div class="grid grid-4" style="margin-bottom:16px;">
                <div class="stat-card"><div class="stat-label">Peringkat MOORA</div><div class="stat-value">#${mooraRes.rank}</div></div>
                <div class="stat-card"><div class="stat-label">Nilai Optimasi (Yi)</div><div class="stat-value">${mooraRes.yi.toFixed(4)}</div></div>
                <div class="stat-card"><div class="stat-label">Total Benefit</div><div class="stat-value" style="color:var(--green);">${mooraRes.benefitSum.toFixed(4)}</div></div>
                <div class="stat-card"><div class="stat-label">Total Cost</div><div class="stat-value" style="color:var(--red);">${mooraRes.costSum.toFixed(4)}</div></div>
            </div>
            <a href="{{ url('/results') }}/${mooraRes.altCode}" class="btn btn-primary">Lihat Breakdown Lengkap Perhitungan MOORA</a>
        `;
    } else {
        document.getElementById('detMooraBox').innerHTML = '<div class="alert-banner">Sparepart ini tidak termasuk dalam 12 alternatif evaluasi periode Desember 2026.</div>';
    }
});
</script>
@endpush
