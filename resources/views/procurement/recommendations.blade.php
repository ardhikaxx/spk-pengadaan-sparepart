@extends('layouts.app', ['breadcrumbs' => [['label' => 'Pengadaan Sparepart'], ['label' => 'Rekomendasi Pengadaan']]])

@section('title', 'Rekomendasi Pengadaan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Rekomendasi Pengadaan Sparepart</h1>
        <p class="page-subtitle">Daftar sparepart yang direkomendasikan untuk pengadaan berdasarkan hasil perangkingan MOORA</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-outline" onclick="simulateExport('Excel', 'Rekomendasi Pengadaan')">Export Rekomendasi</button>
        <button type="button" class="btn btn-primary" id="btnCreatePr">Buat Pengajuan Pengadaan</button>
    </div>
</div>

<div class="alert-banner">
    <i data-lucide="info" style="width:18px;height:18px;flex-shrink:0;"></i>
    <span>Rekomendasi MOORA merupakan bahan pertimbangan pengambilan keputusan dan bukan pengganti persetujuan resmi procurement.</span>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Rekomendasi (Periode Desember 2026)</h3>
        <div style="font-size:13px;">Estimasi Total Anggaran Terpilih: <strong id="selectedBudget" style="color:var(--blue-primary);">Rp 0</strong></div>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-responsive" style="border:none;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="checkAllRec"></th>
                        <th>Rank</th>
                        <th>Kode Material</th>
                        <th>Nama Sparepart</th>
                        <th>Stok / Min</th>
                        <th>Kebutuhan</th>
                        <th>Lead Time</th>
                        <th>Estimasi Harga</th>
                        <th>Total Biaya</th>
                        <th>Prioritas</th>
                    </tr>
                </thead>
                <tbody id="recTableBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const res = window.MOORA.calculate().ranked;

    const updateBudget = () => {
        let total = 0;
        document.querySelectorAll('.rec-check:checked').forEach(cb => {
            total += parseFloat(cb.dataset.cost || 0);
        });
        document.getElementById('selectedBudget').textContent = formatIDR(total);
    };

    document.getElementById('recTableBody').innerHTML = res.map(r => {
        const totalCost = r.price * r.neededQty;
        const cls = r.priority === 'Tinggi' ? 'danger' : (r.priority === 'Sedang' ? 'warning' : 'success');
        return `
            <tr>
                <td><input type="checkbox" class="rec-check" data-code="${r.materialCode}" data-cost="${totalCost}" ${r.priority === 'Tinggi' ? 'checked' : ''}></td>
                <td><strong>#${r.rank}</strong></td>
                <td><code>${r.materialCode}</code></td>
                <td><strong>${r.name}</strong></td>
                <td>${r.currentStock} / ${r.minStock} ${r.unit}</td>
                <td>${r.neededQty} ${r.unit}</td>
                <td>${r.leadTimeDays} Hari</td>
                <td>${formatIDR(r.price)}</td>
                <td><strong>${formatIDR(totalCost)}</strong></td>
                <td><span class="badge badge-${cls}">${r.priority}</span></td>
            </tr>
        `;
    }).join('');

    document.querySelectorAll('.rec-check').forEach(cb => cb.addEventListener('change', updateBudget));
    document.getElementById('checkAllRec').addEventListener('change', (e) => {
        document.querySelectorAll('.rec-check').forEach(cb => { cb.checked = e.target.checked; });
        updateBudget();
    });

    document.getElementById('btnCreatePr').addEventListener('click', () => {
        const checked = document.querySelectorAll('.rec-check:checked');
        if (checked.length === 0) {
            Swal.fire('Pilih Sparepart', 'Silakan centang minimal satu sparepart untuk dibuatkan pengajuan.', 'warning');
            return;
        }
        Swal.fire({
            icon: 'success',
            title: 'Pengajuan Pengadaan Dibuat',
            text: `${checked.length} item sparepart telah dimasukkan ke Daftar Pengadaan dengan nomor PR-2026-1204.`,
            confirmButtonColor: '#2563A6'
        }).then(() => {
            window.location.href = "{{ route('procurement.list') }}";
        });
    });

    updateBudget();
});
</script>
@endpush
