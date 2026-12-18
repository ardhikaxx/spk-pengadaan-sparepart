@extends('layouts.app', ['breadcrumbs' => [['label' => 'Analisis MOORA'], ['label' => 'Matriks Keputusan']]])

@section('title', 'Matriks Keputusan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Matriks Keputusan (X)</h1>
        <p class="page-subtitle">Nilai awal setiap alternatif sparepart pada masing-masing kriteria (C1 - C7)</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-outline" onclick="simulateExport('CSV', 'Matriks Keputusan MOORA')">Export CSV</button>
        <a href="{{ route('moora.normalization') }}" class="btn btn-primary">Lanjut ke Normalisasi &rarr;</a>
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
                        <th title="C1: Tingkat Kekritisan (Benefit)">C1 (B)</th>
                        <th title="C2: Permintaan/Bln (Benefit)">C2 (B)</th>
                        <th title="C3: Frekuensi GI (Benefit)">C3 (B)</th>
                        <th title="C4: Urgensi Lead Time (Benefit)">C4 (B)</th>
                        <th title="C5: Stok Saat Ini (Cost)">C5 (C)</th>
                        <th title="C6: Harga Juta IDR (Cost)">C6 (C)</th>
                        <th title="C7: Risiko Downtime (Benefit)">C7 (B)</th>
                    </tr>
                </thead>
                <tbody id="matrixBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const matrix = window.MOORA.getDecisionMatrix();
    document.getElementById('matrixBody').innerHTML = matrix.map(r => `
        <tr>
            <td><strong><code>${r.altCode}</code></strong></td>
            <td><code>${r.materialCode}</code></td>
            <td>${r.name}</td>
            <td>${r.values.C1}</td>
            <td>${r.values.C2}</td>
            <td>${r.values.C3}</td>
            <td>${r.values.C4}</td>
            <td>${r.values.C5}</td>
            <td>${r.values.C6}</td>
            <td>${r.values.C7}</td>
        </tr>
    `).join('');
});
</script>
@endpush
