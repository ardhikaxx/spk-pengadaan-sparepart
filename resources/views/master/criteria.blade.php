@extends('layouts.app', ['breadcrumbs' => [['label' => 'Master Data'], ['label' => 'Kriteria Penilaian']]])

@section('title', 'Kriteria Penilaian')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kriteria Penilaian MOORA</h1>
        <p class="page-subtitle">Daftar kriteria, atribut (Benefit/Cost), satuan, dan bobot untuk perhitungan prioritas pengadaan</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('master.weights') }}" class="btn btn-outline">Atur Bobot Kriteria</a>
        <button type="button" class="btn btn-primary" id="btnAddCrit">
            <i data-lucide="plus" style="width:16px;height:16px;"></i> Tambah Kriteria
        </button>
    </div>
</div>

<div class="alert-banner">
    <i data-lucide="info" style="width:18px;height:18px;flex-shrink:0;"></i>
    <div>
        <strong>Atribut Benefit vs Cost pada Metode MOORA:</strong>
        <span class="badge badge-success" style="margin:0 4px;">Benefit</span> berarti semakin tinggi nilainya semakin diutamakan (dijumlahkan pada optimasi).
        <span class="badge badge-danger" style="margin:0 4px;">Cost</span> berarti semakin rendah nilainya semakin diutamakan (dikurangkan pada optimasi).
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-responsive" style="border:none;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Deskripsi</th>
                        <th>Atribut</th>
                        <th>Satuan</th>
                        <th>Bobot</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="critTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="critModal" title="Form Kriteria Penilaian">
    <form id="critForm">
        <input type="hidden" id="critEditCode">
        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Kode Kriteria</label>
                <input type="text" id="critCode" class="form-control-full" placeholder="C8" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Atribut</label>
                <select id="critType" class="form-control-full">
                    <option value="benefit">Benefit (Semakin tinggi semakin baik)</option>
                    <option value="cost">Cost (Semakin rendah semakin baik)</option>
                </select>
            </div>
            <div class="form-group" style="grid-column:span 2;">
                <label class="form-label">Nama Kriteria</label>
                <input type="text" id="critName" class="form-control-full" required>
            </div>
            <div class="form-group">
                <label class="form-label">Satuan</label>
                <input type="text" id="critUnit" class="form-control-full" placeholder="Skor (1-5)" required>
            </div>
            <div class="form-group">
                <label class="form-label">Bobot (%)</label>
                <input type="number" id="critWeight" class="form-control-full" value="10" min="0" max="100">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea id="critDesc" class="form-control-full" rows="2"></textarea>
        </div>
    </form>
    <x-slot:footer>
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="button" class="btn btn-primary" id="btnSaveCrit">Simpan</button>
    </x-slot:footer>
</x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const list = window.SPK_DATA.criteria;

    const render = () => {
        document.getElementById('critTableBody').innerHTML = list.map(c => `
            <tr>
                <td><strong><code>${c.code}</code></strong></td>
                <td><strong>${c.name}</strong></td>
                <td style="max-width:300px;color:var(--text-secondary);font-size:12.5px;">${c.desc}</td>
                <td><span class="badge badge-${c.type === 'benefit' ? 'success' : 'danger'}">${c.type.toUpperCase()}</span></td>
                <td>${c.unit}</td>
                <td><strong>${c.weight}%</strong></td>
                <td><span class="badge badge-info">${c.status}</span></td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <button type="button" class="btn btn-outline btn-sm" onclick="editCrit('${c.code}')">Edit</button>
                        <button type="button" class="btn btn-outline btn-sm" style="color:var(--red);" onclick="deleteCrit('${c.code}')">Hapus</button>
                    </div>
                </td>
            </tr>
        `).join('');
    };

    document.getElementById('btnAddCrit').addEventListener('click', () => {
        document.getElementById('critForm').reset();
        document.getElementById('critEditCode').value = '';
        openModal('critModal');
    });

    window.editCrit = (code) => {
        const c = list.find(x => x.code === code);
        if (!c) return;
        document.getElementById('critEditCode').value = c.code;
        document.getElementById('critCode').value = c.code;
        document.getElementById('critName').value = c.name;
        document.getElementById('critType').value = c.type;
        document.getElementById('critUnit').value = c.unit;
        document.getElementById('critWeight').value = c.weight;
        document.getElementById('critDesc').value = c.desc;
        openModal('critModal');
    };

    window.deleteCrit = (code) => {
        Swal.fire({
            title: 'Hapus Kriteria?',
            text: `Hapus kriteria ${code} dari daftar?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC4C4C',
            confirmButtonText: 'Hapus'
        }).then(res => {
            if (res.isConfirmed) {
                const idx = list.findIndex(x => x.code === code);
                if (idx > -1) list.splice(idx, 1);
                render();
                Swal.fire('Terhapus', 'Kriteria berhasil dihapus.', 'success');
            }
        });
    };

    document.getElementById('btnSaveCrit').addEventListener('click', () => {
        const editCode = document.getElementById('critEditCode').value;
        const payload = {
            code: document.getElementById('critCode').value.trim(),
            name: document.getElementById('critName').value.trim(),
            type: document.getElementById('critType').value,
            unit: document.getElementById('critUnit').value.trim(),
            weight: parseFloat(document.getElementById('critWeight').value) || 0,
            desc: document.getElementById('critDesc').value.trim(),
            status: 'Aktif'
        };
        if (editCode) {
            const idx = list.findIndex(x => x.code === editCode);
            if (idx > -1) Object.assign(list[idx], payload);
        } else {
            list.push(payload);
        }
        closeModal('critModal');
        render();
        Swal.fire('Berhasil', 'Kriteria berhasil disimpan.', 'success');
    });

    render();
});
</script>
@endpush
