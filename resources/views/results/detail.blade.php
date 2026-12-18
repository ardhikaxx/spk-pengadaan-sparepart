@extends('layouts.app', ['breadcrumbs' => [
    ['label' => 'Hasil Perangkingan', 'url' => route('results.index')],
    ['label' => 'Detail Hasil MOORA']
]])

@section('title', 'Detail Hasil MOORA')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title" id="detResTitle">Detail Hasil Perhitungan MOORA</h1>
        <p class="page-subtitle" id="detResSub">-</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('results.index') }}" class="btn btn-outline">Kembali ke Ranking</a>
    </div>
</div>

<div class="grid grid-4" id="detResCards" style="margin-bottom:20px;"></div>

<div class="grid grid-3">
    <div class="card" style="grid-column: span 2;">
        <div class="card-header"><h3 class="card-title">Breakdown Perhitungan Kriteria</h3></div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive" style="border:none;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Atribut</th>
                            <th>Nilai Awal</th>
                            <th>Normalisasi (x*<sub>ij</sub>)</th>
                            <th>Bobot (w<sub>j</sub>)</th>
                            <th>Kontribusi (w<sub>j</sub> &times; x*<sub>ij</sub>)</th>
                        </tr>
                    </thead>
                    <tbody id="detResTable"></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Profil Penilaian Kriteria</h3></div>
        <div class="card-body">
            <canvas id="detRadarChart" height="250"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const altCode = "{{ $altCode ?? 'ALT-01' }}";
    const res = window.MOORA.calculate();
    const item = res.ranked.find(r => r.altCode === altCode) || res.ranked[0];

    document.getElementById('detResTitle').textContent = `${item.altCode} — ${item.name}`;
    document.getElementById('detResSub').textContent = `${item.materialCode} • Periode ${item.period} • Plant ${item.plant}`;

    document.getElementById('detResCards').innerHTML = `
        <div class="stat-card"><div class="stat-label">Peringkat</div><div class="stat-value">#${item.rank}</div></div>
        <div class="stat-card"><div class="stat-label">Nilai Optimasi (Yi)</div><div class="stat-value" style="color:var(--blue-primary);">${item.yi.toFixed(4)}</div></div>
        <div class="stat-card"><div class="stat-label">Total Benefit</div><div class="stat-value" style="color:var(--green);">+${item.benefitSum.toFixed(4)}</div></div>
        <div class="stat-card"><div class="stat-label">Total Cost</div><div class="stat-value" style="color:var(--red);">-${item.costSum.toFixed(4)}</div></div>
    `;

    document.getElementById('detResTable').innerHTML = res.criteria.map(c => `
        <tr>
            <td><code>${c.code}</code> ${c.name}</td>
            <td><span class="badge badge-${c.type === 'benefit' ? 'success' : 'danger'}">${c.type}</span></td>
            <td>${item.values[c.code]}</td>
            <td>${item.normalized[c.code].toFixed(4)}</td>
            <td>${c.weight}%</td>
            <td><strong>${c.type === 'benefit' ? '+' : '-'}${item.weighted[c.code].toFixed(4)}</strong></td>
        </tr>
    `).join('');

    new Chart(document.getElementById('detRadarChart'), {
        type: 'radar',
        data: {
            labels: res.criteria.map(c => c.code),
            datasets: [{
                label: 'Nilai Normalisasi',
                data: res.criteria.map(c => item.normalized[c.code].toFixed(4)),
                borderColor: '#2563A6',
                backgroundColor: 'rgba(37, 99, 166, 0.15)'
            }]
        },
        options: { responsive: true }
    });
});
</script>
@endpush
