<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">SPK</div>
        <div class="sidebar-brand">
            <span class="sidebar-brand-title">SPK PRIORITY</span>
            <span class="sidebar-brand-sub">SPK MOORA &bull; Data SAP</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i>
                <span class="nav-text">Dashboard</span>
            </a>
        </div>

        @can('manage-procurement')
            <div class="nav-item">
                <a href="{{ route('spareparts.index') }}" class="nav-link {{ request()->routeIs('spareparts.*') ? 'active' : '' }}">
                    <i data-lucide="database"></i>
                    <span class="nav-text">Input Data</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('usage-logs.index') }}" class="nav-link {{ request()->routeIs('usage-logs.*') ? 'active' : '' }}">
                    <i data-lucide="clipboard-list"></i>
                    <span class="nav-text">Pemakaian Sparepart</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('criteria.index') }}" class="nav-link {{ request()->routeIs('criteria.*') ? 'active' : '' }}">
                    <i data-lucide="sliders-horizontal"></i>
                    <span class="nav-text">Kriteria &amp; Bobot</span>
                </a>
            </div>
        @endcan

        <div class="nav-item">
            <a href="{{ route('moora.index') }}" class="nav-link {{ request()->routeIs('moora.index') ? 'active' : '' }}">
                <i data-lucide="calculator"></i>
                <span class="nav-text">Perhitungan MOORA</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('results.index') }}" class="nav-link {{ request()->routeIs('results.*') ? 'active' : '' }}">
                <i data-lucide="bar-chart-2"></i>
                <span class="nav-text">Hasil Prioritas</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('history.index') }}" class="nav-link {{ request()->routeIs('history.*') ? 'active' : '' }}">
                <i data-lucide="history"></i>
                <span class="nav-text">Riwayat</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        @auth
            <div class="sidebar-role-box">
                <span class="sidebar-role-label">Masuk sebagai</span>
                <span class="sidebar-role-name">{{ auth()->user()->role->label() }}</span>
                <span class="sidebar-role-sub">Data diinput manual dari SAP</span>
            </div>
        @endauth
    </div>
</aside>
