@extends('layouts.app', ['breadcrumbs' => [['label' => 'Input Data Sparepart']]])

@section('title', 'Input Data Sparepart')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Input Data Sparepart</h1>
        <p class="page-subtitle">Masukkan, ubah, atau hapus data sparepart yang akan dihitung prioritasnya.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('criteria.index') }}" class="btn btn-outline">
            <i data-lucide="sliders-horizontal" style="width:16px;height:16px;"></i>
            <span>Kriteria &amp; Kritikalitas</span>
        </a>
        <form method="POST" action="{{ route('moora.calculate') }}" style="margin:0;">
            @csrf
            <input type="hidden" name="redirect_to" value="moora">
            <button type="submit" class="btn btn-primary">
                <i data-lucide="calculator" style="width:16px;height:16px;"></i>
                <span>Hitung MOORA</span>
            </button>
        </form>
    </div>
</div>

<div class="alert-banner">
    <i data-lucide="info" style="width:18px;height:18px;flex-shrink:0;"></i>
    <div>
        Data diambil dari SAP lalu diinput manual. Perbarui jika stok atau harga berubah.
        Nilai kritikalitas (skala 1&ndash;5) hasil wawancara divisi dapat diatur di menu
        <a href="{{ route('criteria.index') }}" style="font-weight:700;">Kriteria &amp; Bobot</a>.
    </div>
</div>

{{-- Tambah Sparepart Form Card --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Tambah sparepart</h3>
            <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">Diisi saat sparepart menyentuh atau mendekati ROP di SAP.</div>
        </div>
        <span class="badge badge-info">Total terdaftar: {{ $totalSpareparts }} material &bull; {{ $belowRopCount }} menyentuh ROP</span>
    </div>
    <div class="card-body">
        <form id="createSparepartForm" method="POST" action="{{ route('spareparts.store') }}">
            @csrf
            <div class="grid grid-3">
                <div class="form-group">
                    <label class="form-label" for="material_number">No. material</label>
                    <input type="text" id="material_number" name="material_number" class="form-control-full" placeholder="Contoh: 10004521" value="{{ old('material_number') }}" required>
                    <div class="form-hint">Kode di SAP</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Deskripsi material</label>
                    <input type="text" id="description" name="description" class="form-control-full" placeholder="Contoh: Bearing 6310 ZZ" value="{{ old('description') }}" required>
                    <div class="form-hint">Nama sparepart</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="current_stock">Stok saat ini</label>
                    <input type="number" id="current_stock" name="current_stock" class="form-control-full" min="0" placeholder="0" value="{{ old('current_stock') }}" required>
                    <div class="form-hint">Satuan unit</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="rop">Reorder point (ROP)</label>
                    <input type="number" id="rop" name="rop" class="form-control-full" min="0" placeholder="0" value="{{ old('rop') }}" required>
                    <div class="form-hint">Batas bawah limit PO</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="lead_time_days">Lead time (hari)</label>
                    <input type="number" id="lead_time_days" name="lead_time_days" class="form-control-full" min="1" placeholder="Contoh: 30" value="{{ old('lead_time_days') }}" required>
                    <div class="form-hint">Lama pengiriman barang</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="annual_usage">Riwayat / frekuensi pemakaian</label>
                    <input type="number" id="annual_usage" name="annual_usage" class="form-control-full" min="0" placeholder="Contoh: 24" value="{{ old('annual_usage') }}" required>
                    <div class="form-hint">Jumlah pakai 12 bulan terakhir (unit/tahun)</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="unit_price">Harga satuan (Rp)</label>
                    <input type="number" id="unit_price" name="unit_price" class="form-control-full" min="1" placeholder="Contoh: 450000" value="{{ old('unit_price') }}" required>
                    <div class="form-hint">Harga terakhir di SAP</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="criticality">Kritikalitas awal (opsional)</label>
                    <select id="criticality" name="criticality" class="form-control-full">
                        @for ($score = 1; $score <= 5; $score++)
                            <option value="{{ $score }}" @selected((int) old('criticality', 3) === $score)>
                                {{ $score }} &mdash; {{ match($score) { 1 => 'Rendah', 2 => 'Cukup Rendah', 3 => 'Sedang', 4 => 'Kritis', 5 => 'Sangat Kritis' } }}
                            </option>
                        @endfor
                    </select>
                    <div class="form-hint">Skala 1&ndash;5, dapat diubah di Kriteria &amp; Bobot</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Selisih stok terhadap ROP</label>
                    <div class="rop-gap-preview">
                        <span style="color:var(--text-secondary);">ROP &minus; Stok (otomatis)</span>
                        <strong id="createRopGapValue" style="font-size:15px;color:var(--blue-primary);">0 unit</strong>
                    </div>
                    <div class="form-hint">Dihitung otomatis untuk kriteria C3</div>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:4px;">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save" style="width:16px;height:16px;"></i>
                    <span>Simpan sparepart</span>
                </button>
                <button type="reset" class="btn btn-outline" id="btnResetCreateForm">Kosongkan</button>
            </div>
        </form>
    </div>
</div>

{{-- Data Sparepart Table Card --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Data sparepart ({{ $spareparts->count() }})</h3>
            <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">Selisih = ROP dikurangi stok, otomatis</div>
        </div>
        <form method="GET" action="{{ route('spareparts.index') }}" class="toolbar-group" style="margin:0;">
            <div class="search-box">
                <i data-lucide="search"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. material atau deskripsi...">
            </div>
            @if ($search !== '')
                <a href="{{ route('spareparts.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-responsive" style="border:none;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. material</th>
                        <th>Deskripsi</th>
                        <th class="num-col">Stok</th>
                        <th class="num-col">ROP</th>
                        <th class="num-col">Selisih</th>
                        <th class="num-col">Lead time</th>
                        <th class="num-col">Pemakaian</th>
                        <th class="num-col">Harga satuan</th>
                        <th style="text-align:center;">Kritikalitas</th>
                        <th style="width:140px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($spareparts as $sp)
                        <tr>
                            <td><code>{{ $sp->material_number }}</code></td>
                            <td><strong>{{ $sp->description }}</strong></td>
                            <td class="num-col">
                                <span style="{{ $sp->current_stock === 0 ? 'color:var(--red);font-weight:700;' : '' }}">
                                    {{ number_format($sp->current_stock, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="num-col">{{ number_format($sp->rop, 0, ',', '.') }}</td>
                            <td class="num-col">
                                <strong>{{ number_format($sp->rop_gap, 0, ',', '.') }}</strong>
                                @if ($sp->raw_rop_difference < 0)
                                    <span class="badge badge-success" style="margin-left:4px;">Aman</span>
                                @endif
                            </td>
                            <td class="num-col">{{ $sp->lead_time_days }} hari</td>
                            <td class="num-col">{{ number_format($sp->annual_usage, 0, ',', '.') }} / tahun</td>
                            <td class="num-col">Rp {{ number_format($sp->unit_price, 0, ',', '.') }}</td>
                            <td style="text-align:center;">
                                <span class="badge badge-info">{{ $sp->criticality }} / 5</span>
                            </td>
                            <td style="text-align:center;">
                                <div style="display:inline-flex;gap:6px;">
                                    <button
                                        type="button"
                                        class="btn btn-outline btn-sm js-edit-sparepart"
                                        data-action="{{ route('spareparts.update', $sp) }}"
                                        data-material="{{ $sp->material_number }}"
                                        data-description="{{ $sp->description }}"
                                        data-stock="{{ $sp->current_stock }}"
                                        data-rop="{{ $sp->rop }}"
                                        data-lead-time="{{ $sp->lead_time_days }}"
                                        data-annual-usage="{{ $sp->annual_usage }}"
                                        data-unit-price="{{ $sp->unit_price }}"
                                        data-criticality="{{ $sp->criticality }}"
                                    >Ubah</button>

                                    <form method="POST" action="{{ route('spareparts.destroy', $sp) }}" class="js-delete-sp-form" data-sp-name="{{ $sp->description }} ({{ $sp->material_number }})" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline btn-sm" style="color:var(--red);">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align:center;padding:28px;color:var(--text-secondary);">
                                Tidak ada data sparepart ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Edit Sparepart Modal --}}
<x-modal id="editSparepartModal" title="Ubah Data Sparepart" size="lg">
    <form id="editSparepartForm" method="POST" action="#">
        @csrf
        @method('PUT')
        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label" for="edit_material_number">No. material</label>
                <input type="text" id="edit_material_number" name="material_number" class="form-control-full" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_description">Deskripsi material</label>
                <input type="text" id="edit_description" name="description" class="form-control-full" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_current_stock">Stok saat ini</label>
                <input type="number" id="edit_current_stock" name="current_stock" class="form-control-full" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_rop">Reorder point (ROP)</label>
                <input type="number" id="edit_rop" name="rop" class="form-control-full" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_lead_time_days">Lead time (hari)</label>
                <input type="number" id="edit_lead_time_days" name="lead_time_days" class="form-control-full" min="1" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_annual_usage">Riwayat / frekuensi pemakaian (unit/tahun)</label>
                <input type="number" id="edit_annual_usage" name="annual_usage" class="form-control-full" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_unit_price">Harga satuan (Rp)</label>
                <input type="number" id="edit_unit_price" name="unit_price" class="form-control-full" min="1" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_criticality">Nilai kritikalitas (1&ndash;5)</label>
                <select id="edit_criticality" name="criticality" class="form-control-full" required>
                    @for ($score = 1; $score <= 5; $score++)
                        <option value="{{ $score }}">{{ $score }}</option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="rop-gap-preview" style="margin-top:4px;">
            <span style="color:var(--text-secondary);">Selisih stok terhadap ROP (otomatis)</span>
            <strong id="editRopGapValue" style="font-size:15px;color:var(--blue-primary);">0 unit</strong>
        </div>
    </form>
    <x-slot:footer>
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" form="editSparepartForm" class="btn btn-primary">Simpan Perubahan</button>
    </x-slot:footer>
</x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const bindGapPreview = (stockId, ropId, outputId) => {
        const stockEl = document.getElementById(stockId);
        const ropEl = document.getElementById(ropId);
        const outEl = document.getElementById(outputId);
        if (!stockEl || !ropEl || !outEl) return () => {};

        const update = () => {
            const stock = parseInt(stockEl.value, 10) || 0;
            const rop = parseInt(ropEl.value, 10) || 0;
            const gap = Math.max(0, rop - stock);
            outEl.textContent = `${gap.toLocaleString('id-ID')} unit`;
        };
        stockEl.addEventListener('input', update);
        ropEl.addEventListener('input', update);
        update();
        return update;
    };

    const refreshCreateGap = bindGapPreview('current_stock', 'rop', 'createRopGapValue');
    const refreshEditGap = bindGapPreview('edit_current_stock', 'edit_rop', 'editRopGapValue');

    const resetBtn = document.getElementById('btnResetCreateForm');
    if (resetBtn) {
        resetBtn.addEventListener('click', () => setTimeout(refreshCreateGap, 0));
    }

    document.querySelectorAll('.js-edit-sparepart').forEach(btn => {
        btn.addEventListener('click', () => {
            const form = document.getElementById('editSparepartForm');
            form.action = btn.dataset.action;
            document.getElementById('edit_material_number').value = btn.dataset.material;
            document.getElementById('edit_description').value = btn.dataset.description;
            document.getElementById('edit_current_stock').value = btn.dataset.stock;
            document.getElementById('edit_rop').value = btn.dataset.rop;
            document.getElementById('edit_lead_time_days').value = btn.dataset.leadTime;
            document.getElementById('edit_annual_usage').value = btn.dataset.annualUsage;
            document.getElementById('edit_unit_price').value = btn.dataset.unitPrice;
            document.getElementById('edit_criticality').value = btn.dataset.criticality;
            refreshEditGap();
            window.openModal('editSparepartModal');
        });
    });

    document.querySelectorAll('.js-delete-sp-form').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus data sparepart?',
                text: `Yakin ingin menghapus ${form.dataset.spName}? Data riwayat perhitungan yang sudah tersimpan tetap aman.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#db5a42',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(res => {
                if (res.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endpush
