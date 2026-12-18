@extends('layouts.app', ['breadcrumbs' => [['label' => 'Analisis MOORA'], ['label' => 'Normalisasi Matriks']]])

@section('title', 'Normalisasi Matriks')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Normalisasi Matriks MOORA</h1>
        <p class="page-subtitle">Normalisasi vektor menggunakan rumus: x*<sub>ij</sub> = x<sub>ij</sub> / &radic;(&Sigma;x<sub>ij</sub>&sup2;)</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('moora.matrix') }}" class="btn btn-outline">&larr; Matriks Keputusan</a>
        <a href="{{ route('moora.optimization') }}" class="btn btn-primary">Lanjut ke Optimasi &rarr;</a>
    </div>
</div>

<div class="alert-banner" id="normExampleBox"></div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <th>Nama Sparepart</th>
                        <th>C1</th><th>C2</th><th>C3</th><th>C4</th><th>C5</th><th>C6</th><th>C7</th>
                    </tr>
                </thead>
                <tbody id="normBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const res = window.MOORA.calculate();
    const first = res.matrix[0];
    document.getElementById('normExampleBox').innerHTML = `
        <i data-lucide="calculator" style="width:18px;height:18px;flex-shrink:0;"></i>
        <div>
            <strong>Contoh Perhitungan Transparan (${first.altCode} &bull; C1):</strong>
            Nilai Awal x<sub>11</sub> = <strong>${first.values.C1}</strong>,
            &Sigma;x<sub>i1</sub>&sup2; = <strong>${res.sumSquares.C1.toFixed(2)}</strong>,
            &radic;(&Sigma;x<sub>i1</sub>&sup2;) = <strong>${res.denominators.C1.toFixed(4)}</strong> &rarr;
            x*<sub>11</sub> = ${first.values.C1} / ${res.denominators.C1.toFixed(4)} = <strong>${first.normalized.C1.toFixed(4)}</strong>
        </div>
    `;
    if (window.lucide) window.lucide.createIcons();

    document.getElementById('normBody').innerHTML = res.matrix.map(r => `
        <tr>
            <td><strong><code>${r.altCode}</code></strong></td>
            <td>${r.name}</td>
            <td>${r.normalized.C1.toFixed(4)}</td>
            <td>${r.normalized.C2.toFixed(4)}</td>
            <td>${r.normalized.C3.toFixed(4)}</td>
            <td>${r.normalized.C4.toFixed(4)}</td>
            <td>${r.normalized.C5.toFixed(4)}</td>
            <td>${r.normalized.C6.toFixed(4)}</td>
            <td>${r.normalized.C7.toFixed(4)}</td>
        </tr>
    `).join('');
});
</script>
@endpush
