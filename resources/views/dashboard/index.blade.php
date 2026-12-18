@extends('layouts.app', ['breadcrumbs' => [['label' => 'Ringkasan']]])

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Ringkasan analisis dan prioritas pengadaan sparepart berdasarkan data SAP</p>
    </div>
    <div class="page-actions">
        <select id="dashboardPeriod" class="form-select">
            <option value="month">Bulan Ini (Des 2026)</option>
            <option value="3months">3 Bulan Terakhir</option>
            <option value="6months">6 Bulan Terakhir</option>
            <option value="year">Tahun Ini (2026)</option>
        </select>
        <a href="{{ route('moora.process') }}" class="btn btn-primary">
            <i data-lucide="play" style="width:16px;height:16px;"></i>
            <span>Mulai Analisis MOORA</span>
        </a>
    </div>
</div>

{{-- 6 Stat Cards --}}
<div class="grid grid-6" style="margin-bottom:24px;">
    <x-stat-card id="statTotalSp" label="Total Sparepart" value="20" icon="wrench" trend="+2" trendType="up" meta="item aktif" />
    <x-stat-card id="statSapMat" label="Material SAP" value="20" icon="server" trend="100%" trendType="up" meta="tersinkron" />
    <x-stat-card id="statCritical" label="Stok Kritis" value="7" icon="alert-triangle" color="red" trend="35%" trendType="down" meta="butuh tindakan" />
    <x-stat-card id="statAlt" label="Alternatif MOORA" value="12" icon="layers" color="yellow" meta="dievaluasi" />
    <x-stat-card id="statHighPrio" label="Prioritas Tinggi" value="5" icon="award" color="green" meta="rekomendasi PO" />
    <x-stat-card id="statSync" label="Sinkronisasi SAP" value="08:15" icon="refresh-cw" meta="18 Des 2026" />
</div>

{{-- Charts Row --}}
<div class="grid grid-3" style="margin-bottom:24px;">
    <div class="card" style="grid-column: span 2;">
        <div class="card-header">
            <h3 class="card-title">Tren Kebutuhan Pengadaan Sparepart per Bulan</h3>
            <span class="badge badge-info">Tahun 2026</span>
        </div>
        <div class="card-body">
            <canvas id="trendChart" height="115"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Distribusi Status Stok</h3>
        </div>
        <div class="card-body" style="display:flex;align-items:center;justify-content:center;">
            <canvas id="stockStatusChart" height="220"></canvas>
        </div>
    </div>
</div>

{{-- Top 5 Priority & Category Chart --}}
<div class="grid grid-3" style="margin-bottom:24px;">
    <div class="card" style="grid-column: span 2;">
        <div class="card-header">
            <h3 class="card-title">Top 5 Prioritas Pengadaan (Hasil MOORA)</h3>
            <a href="{{ route('results.index') }}" class="btn btn-outline btn-sm">Lihat Semua Ranking</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive" style="border:none;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Kode Material</th>
                            <th>Nama Sparepart</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Kebutuhan</th>
                            <th>Nilai Yi</th>
                            <th>Prioritas</th>
                        </tr>
                    </thead>
                    <tbody id="top5TableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Kategori Sparepart</h3>
        </div>
        <div class="card-body">
            <canvas id="categoryChart" height="230"></canvas>
        </div>
    </div>
</div>

{{-- Recent Activities & SAP Sync Info --}}
<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Aktivitas Terbaru</h3>
            <a href="{{ route('settings.activity') }}" style="font-size:12.5px;">Lihat Log</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div id="dashboardActivities"></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Informasi Sinkronisasi Data SAP</h3>
            <span class="badge badge-success">Terhubung</span>
        </div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px;">
                <div>
                    <div style="font-size:12px;color:var(--text-secondary);">SAP System ID</div>
                    <div style="font-weight:600;">PRD (SAP S/4HANA)</div>
                </div>
                <div>
                    <div style="font-size:12px;color:var(--text-secondary);">Waktu Pembaruan Terakhir</div>
                    <div style="font-weight:600;">18 Des 2026, 08:15 WIB</div>
                </div>
                <div>
                    <div style="font-size:12px;color:var(--text-secondary);">Material Berhasil Dimuat</div>
                    <div style="font-weight:600;">20 Material Master</div>
                </div>
                <div>
                    <div style="font-size:12px;color:var(--text-secondary);">Plant Terintegrasi</div>
                    <div style="font-weight:600;">PLT-101, PLT-102</div>
                </div>
            </div>
            <div style="display:flex;gap:10px;">
                <a href="{{ route('sap.summary') }}" class="btn btn-primary">
                    <i data-lucide="server" style="width:16px;height:16px;"></i>
                    <span>Lihat Data SAP</span>
                </a>
                <button type="button" class="btn btn-outline" id="btnQuickSync">
                    <i data-lucide="refresh-cw" style="width:16px;height:16px;"></i>
                    <span>Sinkronisasi SAP</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const data = window.SPK_DATA;
    const mooraRes = window.MOORA.calculate();

    // Update dynamic counts
    const criticalCount = data.spareparts.filter(s => s.currentStock <= s.minStock * 0.5).length;
    const highPrioCount = mooraRes.ranked.filter(r => r.priority === 'Tinggi').length;
    document.querySelector('#statTotalSp .stat-value').textContent = data.spareparts.length;
    document.querySelector('#statSapMat .stat-value').textContent = data.spareparts.length;
    document.querySelector('#statCritical .stat-value').textContent = criticalCount;
    document.querySelector('#statAlt .stat-value').textContent = data.alternatives.length;
    document.querySelector('#statHighPrio .stat-value').textContent = highPrioCount;

    // Top 5 Table
    const top5Body = document.getElementById('top5TableBody');
    top5Body.innerHTML = mooraRes.ranked.slice(0, 5).map(r => {
        const badgeCls = r.priority === 'Tinggi' ? 'danger' : (r.priority === 'Sedang' ? 'warning' : 'success');
        return `
            <tr>
                <td><strong>#${r.rank}</strong></td>
                <td><code>${r.materialCode}</code></td>
                <td><a href="{{ url('/master/spareparts') }}/${r.materialCode}">${r.name}</a></td>
                <td>${r.category}</td>
                <td>${r.currentStock} ${r.unit}</td>
                <td>${r.neededQty} ${r.unit}</td>
                <td><strong>${r.yi.toFixed(4)}</strong></td>
                <td><span class="badge badge-${badgeCls}">${r.priority}</span></td>
            </tr>
        `;
    }).join('');

    // Activities
    document.getElementById('dashboardActivities').innerHTML = data.activities.slice(0, 4).map(a => `
        <div style="padding:12px 20px;border-bottom:1px solid var(--border-color);display:flex;justify-content:space-between;gap:12px;">
            <div>
                <div style="font-weight:600;font-size:13px;">${a.action}</div>
                <div style="font-size:12px;color:var(--text-secondary);">${a.user} &bull; ${a.module}</div>
            </div>
            <div style="font-size:11.5px;color:var(--text-secondary);white-space:nowrap;">${a.time}</div>
        </div>
    `).join('');

    // Charts
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Total Permintaan Sparepart (Unit)',
                data: [145, 162, 158, 189, 210, 234],
                borderColor: '#db5a42',
                backgroundColor: 'rgba(219, 90, 66, 0.12)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    const aman = data.spareparts.filter(s => s.currentStock > s.minStock).length;
    const menipis = data.spareparts.filter(s => s.currentStock <= s.minStock && s.currentStock > s.minStock * 0.5).length;
    new Chart(document.getElementById('stockStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Aman', 'Menipis', 'Kritis'],
            datasets: [{
                data: [aman, menipis, criticalCount],
                backgroundColor: ['#16A36A', '#e8ae68', '#db5a42']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    const catCounts = {};
    data.spareparts.forEach(s => { catCounts[s.category] = (catCounts[s.category] || 0) + 1; });
    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(catCounts),
            datasets: [{
                label: 'Jumlah Material',
                data: Object.values(catCounts),
                backgroundColor: '#a57f60',
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });

    document.getElementById('btnQuickSync').addEventListener('click', () => {
        Swal.fire({
            icon: 'success',
            title: 'Sinkronisasi SAP Berhasil',
            text: '20 Material Master dan Stock Overview telah diperbarui dari SAP.',
            confirmButtonColor: '#2563A6'
        });
    });
});
</script>
@endpush
