@extends('layouts.app', ['breadcrumbs' => [['label' => 'Master Data'], ['label' => 'Bobot Kriteria']]])

@section('title', 'Bobot Kriteria')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pengaturan Bobot Kriteria</h1>
        <p class="page-subtitle">Atur tingkat kepentingan masing-masing kriteria dalam proses optimasi MOORA (Total harus 100%)</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-outline" id="btnResetWeights">Reset Default</button>
        <button type="button" class="btn btn-primary" id="btnSaveWeights">Simpan Bobot</button>
    </div>
</div>

<div class="grid grid-3">
    <div class="card" style="grid-column: span 2;">
        <div class="card-header">
            <h3 class="card-title">Konfigurasi Bobot Kriteria (C1 - C7)</h3>
            <div id="totalWeightBadge" class="badge badge-success">Total: 100% (Valid)</div>
        </div>
        <div class="card-body">
            <div id="weightsContainer"></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Distribusi Bobot</h3>
        </div>
        <div class="card-body">
            <canvas id="weightsChart" height="260"></canvas>
            <p style="font-size:12.5px;color:var(--text-secondary);margin-top:16px;">
                Bobot kriteria (w<sub>j</sub>) akan dikalikan langsung dengan nilai matriks normalisasi pada tahap optimasi MOORA.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const criteria = window.SPK_DATA.criteria;
    const defaultWeights = [20, 15, 15, 15, 15, 10, 10];
    let chart;

    const updateChartAndTotal = () => {
        const total = criteria.reduce((acc, c) => acc + Number(c.weight || 0), 0);
        const badge = document.getElementById('totalWeightBadge');
        if (Math.abs(total - 100) < 0.01) {
            badge.className = 'badge badge-success';
            badge.textContent = `Total: ${total}% (Valid)`;
        } else {
            badge.className = 'badge badge-danger';
            badge.textContent = `Total: ${total}% (Harus 100%)`;
        }

        if (chart) {
            chart.data.datasets[0].data = criteria.map(c => c.weight);
            chart.update();
        }
    };

    const renderSliders = () => {
        const container = document.getElementById('weightsContainer');
        container.innerHTML = criteria.map((c, idx) => `
            <div style="padding:12px 0;border-bottom:1px solid var(--border-color);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <div>
                        <strong><code>${c.code}</code> ${c.name}</strong>
                        <span class="badge badge-${c.type === 'benefit' ? 'success' : 'danger'}" style="margin-left:6px;">${c.type}</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:6px;">
                        <input type="number" class="form-control weight-num" data-idx="${idx}" value="${c.weight}" min="0" max="100" style="width:75px;text-align:right;">
                        <span>%</span>
                    </div>
                </div>
                <input type="range" class="weight-range" data-idx="${idx}" value="${c.weight}" min="0" max="50" style="width:100%;accent-color:var(--blue-primary);">
            </div>
        `).join('');

        document.querySelectorAll('.weight-num, .weight-range').forEach(el => {
            el.addEventListener('input', (e) => {
                const idx = e.target.dataset.idx;
                const val = parseFloat(e.target.value) || 0;
                criteria[idx].weight = val;
                document.querySelector(`.weight-num[data-idx="${idx}"]`).value = val;
                document.querySelector(`.weight-range[data-idx="${idx}"]`).value = val;
                updateChartAndTotal();
            });
        });

        updateChartAndTotal();
    };

    chart = new Chart(document.getElementById('weightsChart'), {
        type: 'doughnut',
        data: {
            labels: criteria.map(c => c.code),
            datasets: [{
                data: criteria.map(c => c.weight),
                backgroundColor: ['#db5a42', '#e8ae68', '#a57f60', '#e3a587', '#ffd275', '#3B281E', '#7A6356']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    document.getElementById('btnResetWeights').addEventListener('click', () => {
        criteria.forEach((c, i) => { c.weight = defaultWeights[i] ?? 10; });
        renderSliders();
        Swal.fire('Direset', 'Bobot dikembalikan ke konfigurasi default (100%).', 'info');
    });

    document.getElementById('btnSaveWeights').addEventListener('click', () => {
        const total = criteria.reduce((acc, c) => acc + Number(c.weight || 0), 0);
        if (Math.abs(total - 100) >= 0.01) {
            Swal.fire('Validasi Gagal', `Total bobot saat ini ${total}%. Total bobot harus tepat 100%.`, 'error');
            return;
        }
        Swal.fire('Tersimpan', 'Bobot kriteria berhasil disimpan untuk perhitungan MOORA.', 'success');
    });

    renderSliders();
});
</script>
@endpush
