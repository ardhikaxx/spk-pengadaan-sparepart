@extends('layouts.app', ['breadcrumbs' => [['label' => 'Pemakaian Sparepart']]])

@section('title', 'Pemakaian Sparepart')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pemakaian Sparepart</h1>
        <p class="page-subtitle">Catat dan pantau pemakaian sparepart harian. Pemakaian 12 bulan terakhir otomatis memperbarui kriteria C4 (Riwayat Pemakaian).</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('dashboard') }}" class="btn btn-outline">
            <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i>
            <span>Ringkasan Dashboard</span>
        </a>
        <form method="POST" action="{{ route('moora.calculate') }}" style="margin:0;">
            @csrf
            <input type="hidden" name="redirect_to" value="results">
            <button type="submit" class="btn btn-primary">
                <i data-lucide="calculator" style="width:16px;height:16px;"></i>
                <span>Hitung prioritas</span>
            </button>
        </form>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-3" style="margin-bottom:20px;">
    <x-stat-card
        label="Total Pemakaian (12 Bulan)"
        :value="number_format($totalUsage12Months, 0, ',', '.') . ' unit'"
        icon="activity"
        meta="akumulasi seluruh sparepart"
    />
    <x-stat-card
        label="Jumlah Catatan Tercatat"
        :value="(string) $totalLogEntries"
        icon="clipboard-list"
        color="yellow"
        meta="transaksi pemakaian tersimpan"
    />
    <x-stat-card
        label="Pemakaian Tertinggi"
        :value="$topUsedSparepart ? $topUsedSparepart->description : '-'"
        icon="trending-up"
        color="green"
        :meta="$topUsedSparepart ? number_format($topUsedSparepart->annual_usage, 0, ',', '.') . ' unit / tahun' : 'belum ada data'"
    />
</div>

<div class="grid grid-3">
    {{-- Left Card: Record Usage Form --}}
    <div class="card" style="margin-bottom:0;">
        <div class="card-header">
            <div>
                <h3 class="card-title">Catat pemakaian</h3>
                <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">Sparepart, tanggal, jumlah terpakai, dan keterangan.</div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('usage-logs.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="usageSparepart">Sparepart</label>
                    <select id="usageSparepart" name="sparepart_id" class="form-control-full" required>
                        <option value="">-- Pilih sparepart --</option>
                        @foreach ($spareparts as $sp)
                            <option value="{{ $sp->id }}" @selected((int) old('sparepart_id', $selectedSparepartId) === $sp->id)>
                                {{ $sp->description }} ({{ $sp->material_number }})
                            </option>
                        @endforeach
                    </select>
                    <div class="form-hint">Pilih dari data sparepart yang sudah diinput</div>
                    @error('sparepart_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label" for="usageDate">Tanggal</label>
                        <input
                            type="date"
                            id="usageDate"
                            name="usage_date"
                            class="form-control-full"
                            value="{{ old('usage_date', now()->timezone('Asia/Jakarta')->toDateString()) }}"
                            required
                        >
                        <div class="form-hint">Tanggal pemakaian</div>
                        @error('usage_date')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="usageQty">Jumlah terpakai</label>
                        <input
                            type="number"
                            id="usageQty"
                            name="quantity"
                            class="form-control-full"
                            min="1"
                            value="{{ old('quantity', 1) }}"
                            placeholder="Contoh: 2"
                            required
                        >
                        <div class="form-hint">Satuan unit</div>
                        @error('quantity')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="usageNotes">Keterangan (opsional)</label>
                    <input
                        type="text"
                        id="usageNotes"
                        name="notes"
                        class="form-control-full"
                        maxlength="255"
                        value="{{ old('notes') }}"
                        placeholder="Contoh: Penggantian rutin motor conveyor"
                    >
                    <div class="form-hint">Catatan lokasi mesin atau keperluan pemakaian</div>
                    @error('notes')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">
                    <i data-lucide="plus-circle" style="width:16px;height:16px;"></i>
                    <span>Simpan pemakaian</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Right Card: Full Usage History Table --}}
    <div class="card" style="grid-column: span 2; margin-bottom:0;">
        <div class="card-header">
            <div>
                <h3 class="card-title">Daftar catatan pemakaian ({{ $usageLogs->count() }})</h3>
                <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">Riwayat pencatatan pemakaian sparepart terurut dari tanggal terbaru.</div>
            </div>
            <form method="GET" action="{{ route('usage-logs.index') }}" class="toolbar-group" style="margin:0;">
                <select name="sparepart_id" class="form-select" onchange="this.form.submit()" style="min-width:210px;">
                    <option value="">Semua Sparepart</option>
                    @foreach ($spareparts as $sp)
                        <option value="{{ $sp->id }}" @selected($selectedSparepartId === $sp->id)>
                            {{ $sp->description }}
                        </option>
                    @endforeach
                </select>
                @if ($selectedSparepartId !== null)
                    <a href="{{ route('usage-logs.index') }}" class="btn btn-outline btn-sm">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive" style="border:none;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:120px;">Tanggal</th>
                            <th>Sparepart</th>
                            <th>Keterangan</th>
                            <th class="num-col" style="width:120px;">Jumlah</th>
                            <th style="width:85px;text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usageLogs as $log)
                            <tr>
                                <td style="white-space:nowrap;">{{ $log->usage_date->translatedFormat('d M Y') }}</td>
                                <td>
                                    <strong>{{ $log->sparepart?->description ?? '-' }}</strong>
                                    @if ($log->sparepart !== null)
                                        <div style="font-size:11.5px;color:var(--text-secondary);">Material {{ $log->sparepart->material_number }}</div>
                                    @endif
                                </td>
                                <td style="color:var(--text-secondary);font-size:12.5px;">{{ $log->notes ?: '—' }}</td>
                                <td class="num-col"><strong>{{ number_format($log->quantity, 0, ',', '.') }} unit</strong></td>
                                <td style="text-align:center;">
                                    <form method="POST" action="{{ route('usage-logs.destroy', $log) }}" class="js-delete-usage-form" data-delete-label="catatan pemakaian {{ $log->sparepart?->description ?? '' }}" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline btn-sm" style="color:var(--red);">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:28px;color:var(--text-secondary);">
                                    Belum ada catatan pemakaian untuk filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-delete-usage-form').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus catatan pemakaian?',
                text: `Yakin ingin menghapus ${form.dataset.deleteLabel}? Total pemakaian 12 bulan akan disesuaikan otomatis.`,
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
