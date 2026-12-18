@extends('layouts.app', ['breadcrumbs' => [['label' => 'Analisis MOORA'], ['label' => 'Optimasi MOORA']]])

@section('title', 'Optimasi MOORA')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Optimasi MOORA (Y<sub>i</sub>)</h1>
        <p class="page-subtitle">Y<sub>i</sub> = &Sigma;(w<sub>j</sub> &times; x*<sub>ij</sub>) Benefit &minus; &Sigma;(w<sub>j</sub> &times; x*<sub>ij</sub>) Cost</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('moora.normalization') }}" class="btn btn-outline">&larr; Normalisasi</a>
        <a href="{{ route('results.index') }}" class="btn btn-primary">Lihat Hasil Perangkingan &rarr;</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <th>Kode Material</th>
                        <th>Nama Sparepart</th>
                        <th>Total Benefit (&Sigma;+)</th>
                        <th>Total Cost (&Sigma;&minus;)</th>
                        <th>Nilai Optimasi (Y<sub>i</sub>)</th>
                        <th>Peringkat</th>
                    </tr>
                </thead>
                <tbody id="optBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const res = window.MOORA.calculate();
    document.getElementById('optBody').innerHTML = res.ranked.map(r => `
        <tr>
            <td><code>${r.altCode}</code></td>
            <td><code>${r.materialCode}</code></td>
            <td><strong>${r.name}</strong></td>
            <td style="color:var(--green);font-weight:600;">+${r.benefitSum.toFixed(4)}</td>
            <td style="color:var(--red);font-weight:600;">-${r.costSum.toFixed(4)}</td>
            <td><strong>${r.yi.toFixed(4)}</strong></td>
            <td><span class="badge badge-info">#${r.rank}</span></td>
        </tr>
    `).join('');
});
</script>
@endpush
