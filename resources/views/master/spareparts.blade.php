@extends('layouts.app', ['breadcrumbs' => [['label' => 'Master Data'], ['label' => 'Data Sparepart']]])

@section('title', 'Data Sparepart')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Sparepart</h1>
        <p class="page-subtitle">Kelola master data sparepart industri yang terhubung dengan kode material SAP</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-outline" onclick="simulateExport('Excel', 'Master Data Sparepart')">
            <i data-lucide="download" style="width:16px;height:16px;"></i> Export Data
        </button>
        <button type="button" class="btn btn-outline" id="btnImportSp">
            <i data-lucide="upload" style="width:16px;height:16px;"></i> Import Data
        </button>
        <button type="button" class="btn btn-primary" id="btnAddSp">
            <i data-lucide="plus" style="width:16px;height:16px;"></i> Tambah Sparepart
        </button>
    </div>
</div>

<div class="grid grid-3" style="margin-bottom:20px;">
    <x-stat-card id="spTotalCard" label="Total Sparepart" value="20" icon="package" meta="terdaftar di sistem" />
    <x-stat-card id="spActiveCard" label="Sparepart Aktif" value="19" icon="check-circle" color="green" meta="siap digunakan" />
    <x-stat-card id="spCatCard" label="Jumlah Kategori" value="7" icon="tag" color="yellow" meta="kelompok material" />
</div>

<div class="card">
    <div class="card-body">
        <div class="table-toolbar">
            <div class="toolbar-group">
                <div class="search-box">
                    <i data-lucide="search"></i>
                    <input type="text" id="spSearch" placeholder="Cari kode atau nama sparepart...">
                </div>
                <select id="spCatFilter" class="form-select">
                    <option value="">Semua Kategori</option>
                </select>
                <select id="spStatusFilter" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="toolbar-group">
                <label style="font-size:12.5px;color:var(--text-secondary);">Tampilkan:</label>
                <select id="spPerPage" class="form-select">
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Material SAP</th>
                        <th>Nama Sparepart</th>
                        <th>Kategori</th>
                        <th>Spesifikasi</th>
                        <th>Satuan</th>
                        <th>Lokasi</th>
                        <th>Min / Max</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="spTableBody"></tbody>
            </table>
        </div>

        <div class="pagination-bar">
            <div id="spPageInfo">Menampilkan 0 data</div>
            <div class="pagination-buttons" id="spPagination"></div>
        </div>
    </div>
</div>

{{-- Modal Tambah / Edit Sparepart --}}
<x-modal id="spModal" title="Form Data Sparepart" size="lg">
    <form id="spForm">
        <input type="hidden" id="spEditId">
        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Kode Material SAP</label>
                <input type="text" id="spCode" class="form-control-full" placeholder="MAT-100045XX" required>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Sparepart</label>
                <input type="text" id="spName" class="form-control-full" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select id="spCategory" class="form-control-full">
                    <option value="Mechanical">Mechanical</option>
                    <option value="Seal & Gasket">Seal & Gasket</option>
                    <option value="Hydraulic">Hydraulic</option>
                    <option value="Conveyor">Conveyor</option>
                    <option value="Filtration">Filtration</option>
                    <option value="Valve & Piping">Valve & Piping</option>
                    <option value="Electrical">Electrical</option>
                    <option value="Pneumatic">Pneumatic</option>
                    <option value="Instrumentation">Instrumentation</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Satuan</label>
                <input type="text" id="spUnit" class="form-control-full" value="PCS" required>
            </div>
            <div class="form-group">
                <label class="form-label">Lokasi Penyimpanan</label>
                <input type="text" id="spLocation" class="form-control-full" placeholder="WH-A01-R01" required>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select id="spStatus" class="form-control-full">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Minimum Stock</label>
                <input type="number" id="spMin" class="form-control-full" value="10" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label">Maximum Stock</label>
                <input type="number" id="spMax" class="form-control-full" value="50" min="1" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Spesifikasi / Deskripsi</label>
            <textarea id="spSpec" class="form-control-full" rows="2" required></textarea>
        </div>
    </form>
    <x-slot:footer>
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="button" class="btn btn-primary" id="btnSaveSp">Simpan Data</button>
    </x-slot:footer>
</x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    let currentPage = 1;
    const spList = window.SPK_DATA.spareparts;

    // Populate category filter
    const cats = [...new Set(spList.map(s => s.category))];
    const catFilter = document.getElementById('spCatFilter');
    cats.forEach(c => {
        const opt = document.createElement('option');
        opt.value = c;
        opt.textContent = c;
        catFilter.appendChild(opt);
    });

    const renderTable = () => {
        const q = document.getElementById('spSearch').value.toLowerCase();
        const cat = catFilter.value;
        const st = document.getElementById('spStatusFilter').value;
        const perPage = parseInt(document.getElementById('spPerPage').value);

        const filtered = spList.filter(s => {
            const matchQ = s.code.toLowerCase().includes(q) || s.name.toLowerCase().includes(q);
            const matchCat = !cat || s.category === cat;
            const matchSt = !st || s.status === st;
            return matchQ && matchCat && matchSt;
        });

        const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
        if (currentPage > totalPages) currentPage = totalPages;
        const start = (currentPage - 1) * perPage;
        const paged = filtered.slice(start, start + perPage);

        document.querySelector('#spTotalCard .stat-value').textContent = spList.length;
        document.querySelector('#spActiveCard .stat-value').textContent = spList.filter(s => s.status === 'Aktif').length;
        document.querySelector('#spCatCard .stat-value').textContent = [...new Set(spList.map(s => s.category))].length;

        const tbody = document.getElementById('spTableBody');
        tbody.innerHTML = paged.map((s, idx) => `
            <tr>
                <td>${start + idx + 1}</td>
                <td><code>${s.code}</code></td>
                <td><strong>${s.name}</strong></td>
                <td>${s.category}</td>
                <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="${s.spec}">${s.spec}</td>
                <td>${s.unit}</td>
                <td>${s.location}</td>
                <td>${s.minStock} / ${s.maxStock}</td>
                <td><span class="badge badge-${s.status === 'Aktif' ? 'success' : 'neutral'}">${s.status}</span></td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ url('/master/spareparts') }}/${s.code}" class="btn btn-outline btn-sm" title="Detail">Detail</a>
                        <button type="button" class="btn btn-outline btn-sm" onclick="editSp(${s.id})">Edit</button>
                        <button type="button" class="btn btn-outline btn-sm" style="color:var(--red);" onclick="deleteSp(${s.id})">Hapus</button>
                    </div>
                </td>
            </tr>
        `).join('') || '<tr><td colspan="10" style="text-align:center;padding:24px;color:var(--text-secondary);">Tidak ada data ditemukan.</td></tr>';

        document.getElementById('spPageInfo').textContent = `Menampilkan ${paged.length} dari ${filtered.length} data`;
        const pagEl = document.getElementById('spPagination');
        pagEl.innerHTML = '';
        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
            btn.textContent = i;
            btn.onclick = () => { currentPage = i; renderTable(); };
            pagEl.appendChild(btn);
        }
    };

    ['spSearch', 'spCatFilter', 'spStatusFilter', 'spPerPage'].forEach(id => {
        document.getElementById(id).addEventListener('input', () => { currentPage = 1; renderTable(); });
    });

    document.getElementById('btnAddSp').addEventListener('click', () => {
        document.getElementById('spForm').reset();
        document.getElementById('spEditId').value = '';
        openModal('spModal');
    });

    document.getElementById('btnImportSp').addEventListener('click', () => {
        Swal.fire({
            icon: 'info',
            title: 'Import Data Sparepart',
            text: 'Fitur ini akan membaca file Excel/CSV atau menarik data dari SAP Material Master.',
            confirmButtonColor: '#2563A6'
        });
    });

    window.editSp = (id) => {
        const s = spList.find(x => x.id === id);
        if (!s) return;
        document.getElementById('spEditId').value = s.id;
        document.getElementById('spCode').value = s.code;
        document.getElementById('spName').value = s.name;
        document.getElementById('spCategory').value = s.category;
        document.getElementById('spUnit').value = s.unit;
        document.getElementById('spLocation').value = s.location;
        document.getElementById('spStatus').value = s.status;
        document.getElementById('spMin').value = s.minStock;
        document.getElementById('spMax').value = s.maxStock;
        document.getElementById('spSpec').value = s.spec;
        openModal('spModal');
    };

    window.deleteSp = (id) => {
        const s = spList.find(x => x.id === id);
        Swal.fire({
            title: 'Hapus Sparepart?',
            text: `Yakin ingin menghapus ${s.name} (${s.code})?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC4C4C',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(res => {
            if (res.isConfirmed) {
                const idx = spList.findIndex(x => x.id === id);
                if (idx > -1) spList.splice(idx, 1);
                renderTable();
                Swal.fire('Terhapus!', 'Data sparepart berhasil dihapus.', 'success');
            }
        });
    };

    document.getElementById('btnSaveSp').addEventListener('click', () => {
        const editId = document.getElementById('spEditId').value;
        const payload = {
            code: document.getElementById('spCode').value.trim(),
            name: document.getElementById('spName').value.trim(),
            category: document.getElementById('spCategory').value,
            unit: document.getElementById('spUnit').value.trim(),
            location: document.getElementById('spLocation').value.trim(),
            status: document.getElementById('spStatus').value,
            minStock: parseInt(document.getElementById('spMin').value) || 0,
            maxStock: parseInt(document.getElementById('spMax').value) || 10,
            spec: document.getElementById('spSpec').value.trim()
        };
        if (!payload.code || !payload.name) {
            Swal.fire('Validasi', 'Kode Material dan Nama Sparepart wajib diisi.', 'warning');
            return;
        }
        if (editId) {
            const idx = spList.findIndex(x => x.id == editId);
            if (idx > -1) Object.assign(spList[idx], payload);
        } else {
            spList.unshift({
                id: Date.now(), ...payload, plant: 'PLT-101', currentStock: 5, qiStock: 0, blockedStock: 0, transitStock: 0,
                price: 500000, leadTimeDays: 14, criticality: 3, demand: 10, frequency: 5, leadTimeScore: 3, downtimeRisk: 3
            });
        }
        closeModal('spModal');
        renderTable();
        Swal.fire('Berhasil!', 'Data sparepart berhasil disimpan.', 'success');
    });

    renderTable();
});
</script>
@endpush
