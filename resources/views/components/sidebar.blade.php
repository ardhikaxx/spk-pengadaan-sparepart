<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">SPK</div>
        <div class="sidebar-brand">
            <span class="sidebar-brand-title">SPK PRIORITY</span>
            <span class="sidebar-brand-sub">Procurement MOORA &bull; SAP</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i>
                <span class="nav-text">Dashboard</span>
            </a>
        </div>

        {{-- Master Data --}}
        @php $masterActive = request()->routeIs('master.*'); @endphp
        <div class="nav-item {{ $masterActive ? 'open' : '' }}">
            <button type="button" class="nav-link {{ $masterActive ? 'active' : '' }}" data-submenu-toggle>
                <i data-lucide="database"></i>
                <span class="nav-text">Master Data</span>
                <i data-lucide="chevron-right" class="nav-arrow"></i>
            </button>
            <div class="nav-submenu">
                <a href="{{ route('master.spareparts') }}" class="nav-sublink {{ request()->routeIs('master.spareparts*') ? 'active' : '' }}">Data Sparepart</a>
                <a href="{{ route('master.criteria') }}" class="nav-sublink {{ request()->routeIs('master.criteria') ? 'active' : '' }}">Kriteria Penilaian</a>
                <a href="{{ route('master.weights') }}" class="nav-sublink {{ request()->routeIs('master.weights') ? 'active' : '' }}">Bobot Kriteria</a>
                <a href="{{ route('master.alternatives') }}" class="nav-sublink {{ request()->routeIs('master.alternatives') ? 'active' : '' }}">Data Alternatif</a>
            </div>
        </div>

        {{-- Data SAP --}}
        @php $sapActive = request()->routeIs('sap.*'); @endphp
        <div class="nav-item {{ $sapActive ? 'open' : '' }}">
            <button type="button" class="nav-link {{ $sapActive ? 'active' : '' }}" data-submenu-toggle>
                <i data-lucide="server"></i>
                <span class="nav-text">Data SAP</span>
                <i data-lucide="chevron-right" class="nav-arrow"></i>
            </button>
            <div class="nav-submenu">
                <a href="{{ route('sap.summary') }}" class="nav-sublink {{ request()->routeIs('sap.summary') ? 'active' : '' }}">Ringkasan Data SAP</a>
                <a href="{{ route('sap.materials') }}" class="nav-sublink {{ request()->routeIs('sap.materials') ? 'active' : '' }}">Material Master</a>
                <a href="{{ route('sap.stock') }}" class="nav-sublink {{ request()->routeIs('sap.stock') ? 'active' : '' }}">Stock Overview</a>
                <a href="{{ route('sap.consumption') }}" class="nav-sublink {{ request()->routeIs('sap.consumption') ? 'active' : '' }}">Material Consumption</a>
                <a href="{{ route('sap.purchasing') }}" class="nav-sublink {{ request()->routeIs('sap.purchasing') ? 'active' : '' }}">Purchasing History</a>
            </div>
        </div>

        {{-- Analisis MOORA --}}
        @php $mooraActive = request()->routeIs('moora.*'); @endphp
        <div class="nav-item {{ $mooraActive ? 'open' : '' }}">
            <button type="button" class="nav-link {{ $mooraActive ? 'active' : '' }}" data-submenu-toggle>
                <i data-lucide="calculator"></i>
                <span class="nav-text">Analisis MOORA</span>
                <i data-lucide="chevron-right" class="nav-arrow"></i>
            </button>
            <div class="nav-submenu">
                <a href="{{ route('moora.process') }}" class="nav-sublink {{ request()->routeIs('moora.process') ? 'active' : '' }}">Proses Perhitungan</a>
                <a href="{{ route('moora.matrix') }}" class="nav-sublink {{ request()->routeIs('moora.matrix') ? 'active' : '' }}">Matriks Keputusan</a>
                <a href="{{ route('moora.normalization') }}" class="nav-sublink {{ request()->routeIs('moora.normalization') ? 'active' : '' }}">Normalisasi Matriks</a>
                <a href="{{ route('moora.optimization') }}" class="nav-sublink {{ request()->routeIs('moora.optimization') ? 'active' : '' }}">Optimasi MOORA</a>
            </div>
        </div>

        {{-- Hasil Perangkingan --}}
        <div class="nav-item">
            <a href="{{ route('results.index') }}" class="nav-link {{ request()->routeIs('results.*') ? 'active' : '' }}">
                <i data-lucide="award"></i>
                <span class="nav-text">Hasil Perangkingan</span>
            </a>
        </div>

        {{-- Pengadaan Sparepart --}}
        @php $procActive = request()->routeIs('procurement.*'); @endphp
        <div class="nav-item {{ $procActive ? 'open' : '' }}">
            <button type="button" class="nav-link {{ $procActive ? 'active' : '' }}" data-submenu-toggle>
                <i data-lucide="shopping-cart"></i>
                <span class="nav-text">Pengadaan Sparepart</span>
                <i data-lucide="chevron-right" class="nav-arrow"></i>
            </button>
            <div class="nav-submenu">
                <a href="{{ route('procurement.recommendations') }}" class="nav-sublink {{ request()->routeIs('procurement.recommendations') ? 'active' : '' }}">Rekomendasi Pengadaan</a>
                <a href="{{ route('procurement.list') }}" class="nav-sublink {{ request()->routeIs('procurement.list') || request()->routeIs('procurement.detail') ? 'active' : '' }}">Daftar Pengadaan</a>
                <a href="{{ route('procurement.history') }}" class="nav-sublink {{ request()->routeIs('procurement.history') ? 'active' : '' }}">Riwayat Pengadaan</a>
            </div>
        </div>

        {{-- Laporan --}}
        @php $repActive = request()->routeIs('reports.*'); @endphp
        <div class="nav-item {{ $repActive ? 'open' : '' }}">
            <button type="button" class="nav-link {{ $repActive ? 'active' : '' }}" data-submenu-toggle>
                <i data-lucide="file-text"></i>
                <span class="nav-text">Laporan</span>
                <i data-lucide="chevron-right" class="nav-arrow"></i>
            </button>
            <div class="nav-submenu">
                <a href="{{ route('reports.moora') }}" class="nav-sublink {{ request()->routeIs('reports.moora') ? 'active' : '' }}">Laporan Hasil MOORA</a>
                <a href="{{ route('reports.priority') }}" class="nav-sublink {{ request()->routeIs('reports.priority') ? 'active' : '' }}">Laporan Prioritas Sparepart</a>
                <a href="{{ route('reports.sap') }}" class="nav-sublink {{ request()->routeIs('reports.sap') ? 'active' : '' }}">Laporan Data SAP</a>
            </div>
        </div>

        {{-- Pengaturan --}}
        @php $setActive = request()->routeIs('settings.*'); @endphp
        <div class="nav-item {{ $setActive ? 'open' : '' }}">
            <button type="button" class="nav-link {{ $setActive ? 'active' : '' }}" data-submenu-toggle>
                <i data-lucide="settings"></i>
                <span class="nav-text">Pengaturan</span>
                <i data-lucide="chevron-right" class="nav-arrow"></i>
            </button>
            <div class="nav-submenu">
                <a href="{{ route('settings.profile') }}" class="nav-sublink {{ request()->routeIs('settings.profile') ? 'active' : '' }}">Profil Pengguna</a>
                <a href="{{ route('settings.system') }}" class="nav-sublink {{ request()->routeIs('settings.system') ? 'active' : '' }}">Konfigurasi Sistem</a>
                <a href="{{ route('settings.activity') }}" class="nav-sublink {{ request()->routeIs('settings.activity') ? 'active' : '' }}">Aktivitas Sistem</a>
            </div>
        </div>
    </nav>

    <div class="sidebar-footer">
        <i data-lucide="shield-check" style="width:16px;height:16px;flex-shrink:0;"></i>
        <span class="sidebar-footer-text">Enterprise v1.0 &bull; SAP S/4HANA</span>
    </div>
</aside>
