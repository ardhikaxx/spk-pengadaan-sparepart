@extends('layouts.app', ['breadcrumbs' => [['label' => 'Master Data'], ['label' => 'Data Alternatif']]])

@section('title', 'Data Alternatif')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Alternatif Pengadaan</h1>
        <p class="page-subtitle">Daftar sparepart yang dievaluasi pada periode analisis MOORA saat ini</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-outline" id="btnAutoGenAlt">Generate Alternatif Otomatis</button>
        <button type="button" class="btn btn-outline" id="btnImportSapAlt">Import dari SAP</button>
        <button type="button" class="btn btn-primary" id="btnAddAlt">+ Tambah Alternatif</button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-toolbar">
            <div class="toolbar-group">
                <select id="altPlantFilter" class="form-select">
                    <option value="">Semua Plant</option>
                    <option value="PLT-101">PLT-101</option>
                    <option value="PLT-102">PLT-102</option>
                </select>
                <select id="altPeriodFilter" class="form-select">
                    <option value="Desember 2026">Desember 2026</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode Alternatif</th>
                        <th>Kode Material</th>
                        <th>Nama Sparepart</th>
                        <th>Plant</th>
                        <th>Periode Analisis</th>
                        <th>Kebutuhan</th>
                        <th>Status Evaluasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="altTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="altDetailModal" title="Detail Nilai Awal Kriteria Alternatif">
    <div id="altDetailContent"></div>
    <x-slot:footer>
        <button type="button" class="btn btn-outline" data-modal-close>Tutup</button>
    </x-slot:footer>
</x-modal>

<x-modal id="altAddModal" title="Tambah Alternatif Pengadaan">
    <form id="altAddForm">
        <div class="form-group">
            <label class="form-label">Pilih Sparepart</label>
            <select id="altSpSelect" class="form-control-full"></select>
        </div>
        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Plant</label>
                <select id="altPlantInput" class="form-control-full">
                    <option value="PLT-101">PLT-101</option>
                    <option value="PLT-102">PLT-102</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah Kebutuhan</label>
                <input type="number" id="altQtyInput" class="form-control-full" value="10" min="1">
            </div>
        </div>
    </form>
    <x-slot:footer>
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="button" class="btn btn-primary" id="btnSaveAlt">Tambahkan</button>
    </x-slot:footer>
</x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const alts = window.SPK_DATA.alternatives;
    const sps = window.SPK_DATA.spareparts;

    const render = () => {
        const plant = document.getElementById('altPlantFilter').value;
        const filtered = alts.filter(a => !plant || a.plant === plant);

        document.getElementById('altTableBody').innerHTML = filtered.map(a => {
            const sp = sps.find(s => s.code === a.materialCode) || {};
            return `
                <tr>
                    <td><strong><code>${a.altCode}</code></strong></td>
                    <td><code>${a.materialCode}</code></td>
                    <td>${sp.name || '-'}</td>
                    <td>${a.plant}</td>
                    <td>${a.period}</td>
                    <td>${a.neededQty} ${sp.unit || 'PCS'}</td>
                    <td><span class="badge badge-info">${a.status}</span></td>
                    <td>
                        <button type="button" class="btn btn-outline btn-sm" onclick="viewAlt('${a.altCode}')">Detail Nilai</button>
                    </td>
                </tr>
            `;
        }).join('');
    };

    window.viewAlt = (altCode) => {
        const row = window.MOORA.getDecisionMatrix().find(r => r.altCode === altCode);
        if (!row) return;
        document.getElementById('altDetailContent').innerHTML = `
            <div style="margin-bottom:14px;">
                <strong>${row.altCode} &mdash; ${row.name}</strong> (<code>${row.materialCode}</code>)
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead><tr><th>Kriteria</th><th>Nilai Awal</th></tr></thead>
                    <tbody>
                        ${window.SPK_DATA.criteria.map(c => `
                            <tr><td><code>${c.code}</code> ${c.name}</td><td><strong>${row.values[c.code]}</strong> ${c.unit}</td></tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
        openModal('altDetailModal');
    };

    document.getElementById('altPlantFilter').addEventListener('change', render);

    document.getElementById('btnAddAlt').addEventListener('click', () => {
        document.getElementById('altSpSelect').innerHTML = sps.map(s => `<option value="${s.code}">${s.code} - ${s.name}</option>`).join('');
        openModal('altAddModal');
    });

    document.getElementById('btnSaveAlt').addEventListener('click', () => {
        const code = document.getElementById('altSpSelect').value;
        const nextNum = String(alts.length + 1).padStart(2, '0');
        alts.push({
            altCode: `ALT-${nextNum}`,
            materialCode: code,
            period: 'Desember 2026',
            plant: document.getElementById('altPlantInput').value,
            neededQty: parseInt(document.getElementById('altQtyInput').value) || 5,
            status: 'Siap Evaluasi'
        });
        closeModal('altAddModal');
        render();
        Swal.fire('Berhasil', 'Alternatif baru ditambahkan ke daftar evaluasi.', 'success');
    });

    document.getElementById('btnImportSapAlt').addEventListener('click', () => {
        Swal.fire('Import SAP Berhasil', 'Material dengan stok di bawah minimum telah disinkronkan dari SAP MRP.', 'info');
    });

    document.getElementById('btnAutoGenAlt').addEventListener('click', () => {
        Swal.fire('Generate Otomatis', '12 alternatif prioritas telah digenerate berdasarkan threshold stok kritis & menipis.', 'success');
    });

    render();
});
</script>
@endpush
