@extends('layouts.app', ['breadcrumbs' => [['label' => 'Ringkasan']]])

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Ringkasan pemakaian sparepart 12 bulan terakhir dan urutan prioritas pengadaan MOORA.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('usage-logs.index') }}" class="btn btn-outline">
            <i data-lucide="clipboard-list" style="width:16px;height:16px;"></i>
            <span>Catat pemakaian</span>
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

{{-- Top Row: 12-Month Usage Summary --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <div>
            <h3 class="card-title">Ringkasan pemakaian sparepart</h3>
            <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">Jumlah unit terpakai per sparepart</div>
        </div>
        <span class="badge badge-neutral">12 bulan terakhir &middot; total {{ number_format($totalUsage12Months, 0, ',', '.') }} unit</span>
    </div>
    <div class="card-body">
        @if ($usageSummary->isEmpty())
            <div class="empty-state">
                <i data-lucide="package-open" style="width:32px;height:32px;color:var(--text-secondary);"></i>
                <h4>Belum ada data sparepart</h4>
                <p>Tambahkan data sparepart terlebih dahulu untuk melihat ringkasan pemakaian 12 bulan terakhir.</p>
            </div>
        @else
            <div class="usage-bar-list">
                @foreach ($usageSummary as $sparepart)
                    @php
                        $percent = $maxUsage > 0 ? round(($sparepart->annual_usage / $maxUsage) * 100, 1) : 0;
                    @endphp
                    <div class="usage-bar-row">
                        <span class="usage-bar-name" title="{{ $sparepart->description }} ({{ $sparepart->material_number }})">
                            {{ $sparepart->description }}
                        </span>
                        <div class="usage-bar-track">
                            <div class="usage-bar-fill" style="width: {{ max(4, $percent) }}%;"></div>
                        </div>
                        <span class="usage-bar-value">{{ number_format($sparepart->annual_usage, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Bottom Row: Recent Usage Summary (Read-only Preview linking to dedicated Pemakaian Sparepart menu) --}}
<div class="card" style="margin-bottom:0;">
    <div class="card-header">
        <div>
            <h3 class="card-title">Catatan pemakaian terbaru</h3>
            <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">
                Menampilkan 5 pencatatan terakhir. Input dan pengelolaan lengkap tersedia di menu Pemakaian Sparepart.
            </div>
        </div>
        <a href="{{ route('usage-logs.index') }}" class="btn btn-outline btn-sm">
            <span>Kelola pemakaian</span>
            <i data-lucide="arrow-right" style="width:14px;height:14px;"></i>
        </a>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-responsive" style="border:none;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:140px;">Tanggal</th>
                        <th>Sparepart</th>
                        <th>Keterangan</th>
                        <th class="num-col" style="width:140px;">Jumlah terpakai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentUsageLogs as $log)
                        <tr>
                            <td style="white-space:nowrap;">{{ $log->usage_date->translatedFormat('d M Y') }}</td>
                            <td>
                                <strong>{{ $log->sparepart?->description ?? '-' }}</strong>
                                @if ($log->sparepart !== null)
                                    <div style="font-size:11.5px;color:var(--text-secondary);">Material {{ $log->sparepart->material_number }}</div>
                                @endif
                            </td>
                            <td style="color:var(--text-secondary);">{{ $log->notes ?: '—' }}</td>
                            <td class="num-col"><strong>{{ number_format($log->quantity, 0, ',', '.') }} unit</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:28px;color:var(--text-secondary);">
                                Belum ada catatan pemakaian sparepart.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
