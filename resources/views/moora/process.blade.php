@extends('layouts.app', ['breadcrumbs' => [['label' => 'Analisis MOORA'], ['label' => 'Proses Perhitungan']]])

@section('title', 'Proses Perhitungan MOORA')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Proses Perhitungan MOORA</h1>
        <p class="page-subtitle">Wizard perhitungan Multi-Objective Optimization on the Basis of Ratio Analysis</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-primary" id="btnRunMoora">
            <i data-lucide="play" style="width:16px;height:16px;"></i> Mulai Perhitungan MOORA
        </button>
    </div>
</div>

<div class="wizard-steps" id="wizardSteps">
    <div class="wizard-step active" data-step="1"><span class="step-num">1</span><span>Periode &amp; Alternatif</span></div>
    <div class="wizard-step" data-step="2"><span class="step-num">2</span><span>Kriteria &amp; Bobot</span></div>
    <div class="wizard-step" data-step="3"><span class="step-num">3</span><span>Tinjau Data SAP</span></div>
    <div class="wizard-step" data-step="4"><span class="step-num">4</span><span>Kalkulasi MOORA</span></div>
    <div class="wizard-step" data-step="5"><span class="step-num">5</span><span>Hasil Ranking</span></div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Parameter Analisis</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">Periode Analisis</label>
                <select class="form-control-full"><option>Desember 2026</option></select>
            </div>
            <div class="form-group">
                <label class="form-label">Plant</label>
                <select class="form-control-full"><option>Semua Plant (PLT-101 &amp; PLT-102)</option></select>
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah Alternatif &amp; Kriteria</label>
                <div style="padding:10px;background:var(--bg-main);border-radius:var(--radius-sm);font-weight:600;">
                    12 Alternatif Sparepart &bull; 7 Kriteria (Total Bobot 100%)
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Log Eksekusi Perhitungan</h3></div>
        <div class="card-body">
            <div id="calcLog" style="font-size:13px;color:var(--text-secondary);display:flex;flex-direction:column;gap:8px;">
                <div>Menunggu eksekusi perhitungan MOORA...</div>
            </div>
            <div id="calcDoneActions" style="display:none;margin-top:16px;gap:8px;flex-wrap:wrap;">
                <a href="{{ route('moora.matrix') }}" class="btn btn-outline btn-sm">Matriks Keputusan</a>
                <a href="{{ route('moora.normalization') }}" class="btn btn-outline btn-sm">Normalisasi</a>
                <a href="{{ route('moora.optimization') }}" class="btn btn-outline btn-sm">Optimasi</a>
                <a href="{{ route('results.index') }}" class="btn btn-primary btn-sm">Lihat Hasil Ranking</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('btnRunMoora').addEventListener('click', () => {
        const steps = document.querySelectorAll('.wizard-step');
        const log = document.getElementById('calcLog');
        const actions = document.getElementById('calcDoneActions');
        actions.style.display = 'none';
        log.innerHTML = '';

        const messages = [
            '1. Membaca 12 data alternatif sparepart dari SAP...',
            '2. Membentuk Matriks Keputusan (12 x 7)...',
            '3. Melakukan Normalisasi Vektor (x*ij = xij / sqrt(sum(xij^2)))...',
            '4. Menghitung Nilai Optimasi Yi (Benefit - Cost)...',
            '5. Menentukan Peringkat Prioritas Pengadaan...'
        ];

        messages.forEach((msg, idx) => {
            setTimeout(() => {
                steps.forEach((s, sIdx) => {
                    s.classList.remove('active');
                    if (sIdx < idx) s.classList.add('done');
                    if (sIdx === idx) s.classList.add('active');
                });
                const div = document.createElement('div');
                div.style.color = 'var(--text-primary)';
                div.innerHTML = `<span class="badge badge-success">OK</span> ${msg}`;
                log.appendChild(div);

                if (idx === messages.length - 1) {
                    steps[idx].classList.remove('active');
                    steps[idx].classList.add('done');
                    actions.style.display = 'flex';
                    Swal.fire({
                        icon: 'success',
                        title: 'Perhitungan MOORA Berhasil',
                        text: '12 alternatif sparepart telah selesai dihitung dan diranking.',
                        confirmButtonColor: '#2563A6'
                    });
                }
            }, idx * 450);
        });
    });
});
</script>
@endpush
