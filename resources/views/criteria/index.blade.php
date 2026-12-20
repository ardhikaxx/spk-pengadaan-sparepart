@extends('layouts.app', ['breadcrumbs' => [['label' => 'Kriteria & Bobot']]])

@section('title', 'Kriteria & Bobot')

@section('content')
<form id="criteriaForm" method="POST" action="{{ route('criteria.update') }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="calculate_after" id="calculateAfterInput" value="0">

    <div class="page-header">
        <div>
            <h1 class="page-title">Kriteria &amp; Bobot</h1>
            <p class="page-subtitle">Tentukan jenis kriteria (benefit atau cost), bobotnya, dan nilai kritikalitas dari hasil wawancara.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('spareparts.index') }}" class="btn btn-outline">Kembali</a>
            <button type="submit" class="btn btn-outline" id="btnSaveOnly">
                <i data-lucide="save" style="width:16px;height:16px;"></i>
                <span>Simpan</span>
            </button>
            <button type="submit" class="btn btn-primary" id="btnSaveAndCalc">
                <i data-lucide="calculator" style="width:16px;height:16px;"></i>
                <span>Simpan &amp; hitung MOORA</span>
            </button>
        </div>
    </div>

    <div class="grid grid-3">
        {{-- Left Card: Five Criteria & Weights --}}
        <div class="card" style="grid-column: span 2; margin-bottom:0;">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Lima kriteria penilaian</h3>
                    <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">Total bobot seluruh kriteria harus tepat 100%.</div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:65px;">Kode</th>
                                <th>Kriteria</th>
                                <th style="width:130px;">Jenis</th>
                                <th style="width:140px;">Sumber data</th>
                                <th style="width:125px;">Bobot</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($criteria as $index => $criterion)
                                @php
                                    $oldType = old("criteria.{$index}.type", $criterion->type->value);
                                    $oldWeight = old("criteria.{$index}.weight", rtrim(rtrim(number_format((float) $criterion->weight, 2, '.', ''), '0'), '.'));
                                @endphp
                                <tr>
                                    <td>
                                        <input type="hidden" name="criteria[{{ $index }}][id]" value="{{ $criterion->id }}">
                                        <strong><code>{{ $criterion->code }}</code></strong>
                                    </td>
                                    <td>
                                        <div style="font-weight:600;color:var(--text-primary);">{{ $criterion->name }}</div>
                                        <div style="font-size:12px;color:var(--text-secondary);">{{ $criterion->description }}</div>
                                    </td>
                                    <td>
                                        <select name="criteria[{{ $index }}][type]" class="form-select" style="width:100%;">
                                            <option value="benefit" @selected($oldType === 'benefit')>Benefit</option>
                                            <option value="cost" @selected($oldType === 'cost')>Cost</option>
                                        </select>
                                    </td>
                                    <td style="font-size:12.5px;color:var(--text-secondary);">{{ $criterion->data_source }}</td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:6px;">
                                            <input
                                                type="number"
                                                name="criteria[{{ $index }}][weight]"
                                                class="form-control js-weight-input"
                                                value="{{ $oldWeight }}"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                style="width:82px;text-align:right;"
                                                required
                                            >
                                            <span style="font-weight:600;color:var(--text-secondary);">%</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @php $isValidWeight = abs($totalWeight - 100.0) <= 0.01; @endphp
                <div class="weight-summary-bar {{ $isValidWeight ? 'valid' : 'invalid' }}" id="weightSummaryBar">
                    <span>Total bobot</span>
                    <span id="weightSummaryText">
                        {{ rtrim(rtrim(number_format($totalWeight, 2, '.', ''), '0'), '.') }}%
                        {{ $isValidWeight ? '✓ valid' : '✕ harus tepat 100%' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Right Card: Criticality Rating per Sparepart (1-5) --}}
        <div class="card" style="margin-bottom:0;">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Nilai kritikalitas</h3>
                    <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">Hasil wawancara, 1 = rendah, 5 = sangat kritis.</div>
                </div>
            </div>
            <div class="card-body" style="padding:0;">
                @if ($spareparts->isEmpty())
                    <div class="empty-state">
                        <p>Belum ada sparepart. Tambahkan sparepart terlebih dahulu di menu Input Data.</p>
                    </div>
                @else
                    <div class="table-responsive" style="border:none;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Sparepart</th>
                                    <th style="width:170px;">Skor (1&ndash;5)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($spareparts as $sp)
                                    @php
                                        $score = (int) old("criticality.{$sp->id}", $sp->criticality);
                                    @endphp
                                    <tr>
                                        <td>
                                            <div style="font-weight:600;">{{ $sp->description }}</div>
                                            <div style="font-size:11.5px;color:var(--text-secondary);">{{ $sp->material_number }}</div>
                                        </td>
                                        <td>
                                            <input type="hidden" name="criticality[{{ $sp->id }}]" value="{{ $score }}" class="js-crit-hidden" data-sp-id="{{ $sp->id }}">
                                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                                <div class="crit-dots" data-sp-id="{{ $sp->id }}">
                                                    @for ($dot = 1; $dot <= 5; $dot++)
                                                        <button
                                                            type="button"
                                                            class="crit-dot {{ $dot <= $score ? 'filled' : '' }}"
                                                            data-value="{{ $dot }}"
                                                            title="Skor {{ $dot }}"
                                                            aria-label="Kritikalitas {{ $sp->description }} skor {{ $dot }}"
                                                        ></button>
                                                    @endfor
                                                </div>
                                                <span class="crit-score-text" id="critText-{{ $sp->id }}">{{ $score }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const weightInputs = document.querySelectorAll('.js-weight-input');
    const summaryBar = document.getElementById('weightSummaryBar');
    const summaryText = document.getElementById('weightSummaryText');
    const calcInput = document.getElementById('calculateAfterInput');

    const computeTotalWeight = () => {
        let sum = 0;
        weightInputs.forEach(input => {
            sum += parseFloat(input.value) || 0;
        });
        return Math.round(sum * 100) / 100;
    };

    const refreshWeightSummary = () => {
        const total = computeTotalWeight();
        const isValid = Math.abs(total - 100) <= 0.01;
        summaryBar.classList.toggle('valid', isValid);
        summaryBar.classList.toggle('invalid', !isValid);
        const formatted = Number.isInteger(total) ? String(total) : total.toFixed(2);
        summaryText.textContent = isValid
            ? `${formatted}% ✓ valid`
            : `${formatted}% ✕ harus tepat 100%`;
        return isValid;
    };

    weightInputs.forEach(input => input.addEventListener('input', refreshWeightSummary));
    refreshWeightSummary();

    document.querySelectorAll('.crit-dots').forEach(group => {
        const spId = group.dataset.spId;
        const hidden = document.querySelector(`.js-crit-hidden[data-sp-id="${spId}"]`);
        const label = document.getElementById(`critText-${spId}`);
        const dots = group.querySelectorAll('.crit-dot');

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                const value = parseInt(dot.dataset.value, 10);
                hidden.value = value;
                label.textContent = value;
                dots.forEach(d => {
                    d.classList.toggle('filled', parseInt(d.dataset.value, 10) <= value);
                });
            });
        });
    });

    document.getElementById('btnSaveOnly')?.addEventListener('click', () => {
        calcInput.value = '0';
    });

    document.getElementById('btnSaveAndCalc')?.addEventListener('click', () => {
        calcInput.value = '1';
    });

    document.getElementById('criteriaForm').addEventListener('submit', (e) => {
        if (!refreshWeightSummary()) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Total Bobot Tidak Valid',
                text: `Total bobot saat ini ${computeTotalWeight()}%. Total bobot seluruh kriteria harus tepat 100%.`,
                confirmButtonColor: '#db5a42'
            });
        }
    });
});
</script>
@endpush
