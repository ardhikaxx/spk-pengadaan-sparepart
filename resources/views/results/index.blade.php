@extends('layouts.app', ['breadcrumbs' => [['label' => 'Hasil Perangkingan']]])

@section('title', 'Hasil Perangkingan MOORA')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Hasil Perangkingan MOORA</h1>
        <p class="page-subtitle">Periode: Desember 2026 &bull; Plant: PLT-101 &amp; PLT-102 &bull; Status: Selesai Dihitung</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-outline" onclick="simulateExport('Excel', 'Hasil Perangkingan MOORA')">Export Laporan</button>
        <a href="{{ route('procurement.recommendations') }}" class="btn btn-primary">Lihat Rekomendasi Pengadaan</a>
    </div>
</div>

<div class="grid grid-3" id="top3Cards" style="margin-bottom:24px;"></div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-header"><h3 class="card-title">Perbandingan Nilai Optimasi (Y<sub>i</sub>) Seluruh Alternatif</h3></div>
    <div class="card-body">
        <canvas id="rankingChart" height="80"></canvas>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tabel Lengkap Hasil Perangkingan</h3>
        <div class="toolbar-group">
            <input type="text" id="resSearch" class="form-control" placeholder="Cari sparepart...">
            <select id="resPrioFilter" class="form-select">
                <option value="">Semua Prioritas</option>
                <option value="Tinggi">Prioritas Tinggi</option>
                <option value="Sedang">Prioritas Sedang</option>
                <option value="Rendah">Prioritas Rendah</option>
            </select>
        </div>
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
                        <th>Benefit</th>
                        <th>Cost</th>
                        <th>Nilai Y<sub>i</sub></th>
                        <th>Prioritas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="resTableBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const res = window.MOORA.calculate();

    // Top 3 Cards
    document.getElementById('top3Cards').innerHTML = res.ranked.slice(0, 3).map(r => `
        <div class="stat-card" style="border-top:3px solid ${r.rank === 1 ? 'var(--blue-primary)' : 'var(--navy-dark)'};">
            <div class="stat-top">
                <span class="badge badge-info">Peringkat #${r.rank}</span>
                <span class="badge badge-${r.priority === 'Tinggi' ? 'danger' : 'warning'}">${r.priority}</span>
            </div>
            <div style="font-weight:700;font-size:15px;">${r.name}</div>
            <div style="font-size:12px;color:var(--text-secondary);"><code>${r.materialCode}</code> &bull; Stok: ${r.currentStock} ${r.unit}</div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px;">
                <span style="font-size:12px;color:var(--text-secondary);">Nilai Yi:</span>
                <strong style="font-size:18px;color:var(--blue-primary);">${r.yi.toFixed(4)}</strong>
            </div>
        </div>
    `).join('');

    new Chart(document.getElementById('rankingChart'), {
        type: 'bar',
        data: {
            labels: res.ranked.map(r => `${r.altCode} (${r.materialCode})`),
            datasets: [{ label: 'Nilai Optimasi (Yi)', data: res.ranked.map(r => r.yi.toFixed(4)), backgroundColor: '#db5a42', borderRadius: 4 }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    const renderTable = () => {
        const q = document.getElementById('resSearch').value.toLowerCase();
        const pf = document.getElementById('resPrioFilter').value;
        const rows = res.ranked.filter(r =>
            (r.name.toLowerCase().includes(q) || r.materialCode.toLowerCase().includes(q)) &&
            (!pf || r.priority === pf)
        );
        document.getElementById('resTableBody').innerHTML = rows.map(r => {
            const cls = r.priority === 'Tinggi' ? 'danger' : (r.priority === 'Sedang' ? 'warning' : 'success');
            return `
                <tr>
                    <td><strong>#${r.rank}</strong></td>
                    <td><code>${r.materialCode}</code></td>
                    <td><strong>${r.name}</strong></td>
                    <td>${r.category}</td>
                    <td>${r.currentStock} ${r.unit}</td>
                    <td>${r.neededQty} ${r.unit}</td>
                    <td style="color:var(--green);">+${r.benefitSum.toFixed(4)}</td>
                    <td style="color:var(--red);">-${r.costSum.toFixed(4)}</td>
                    <td><strong>${r.yi.toFixed(4)}</strong></td>
                    <td><span class="badge badge-${cls}">${r.priority}</span></td>
                    <td><a href="{{ url('/results') }}/${r.altCode}" class="btn btn-outline btn-sm">Detail</a></td>
                </tr>
            `;
        }).join('');
    };

    document.getElementById('resSearch').addEventListener('input', renderTable);
    document.getElementById('resPrioFilter').addEventListener('change', renderTable);
    renderTable();
});
</script>
@endpush
