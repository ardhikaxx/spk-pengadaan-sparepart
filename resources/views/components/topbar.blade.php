<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="btn-icon" id="sidebarToggle" title="Toggle Sidebar">
            <i data-lucide="menu" style="width:18px;height:18px;"></i>
        </button>
        <div class="topbar-title-group">
            <nav class="breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                @isset($breadcrumbs)
                    @foreach($breadcrumbs as $crumb)
                        <span>/</span>
                        @if(isset($crumb['url']))
                            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                        @else
                            <span style="color:var(--text-primary);font-weight:600;">{{ $crumb['label'] }}</span>
                        @endif
                    @endforeach
                @endisset
            </nav>
        </div>
    </div>

    <div class="topbar-right">
        <div class="period-pill" title="Periode Analisis Aktif">
            <i data-lucide="calendar" style="width:14px;height:14px;"></i>
            <span>Periode: Des 2026</span>
        </div>

        {{-- Notification Dropdown --}}
        <div class="dropdown-wrapper">
            <button type="button" class="btn-icon" id="notifToggle" title="Notifikasi">
                <i data-lucide="bell" style="width:18px;height:18px;"></i>
                <span class="notif-badge" id="notifCount">4</span>
            </button>
            <div class="dropdown-panel" id="notifPanel">
                <div class="dropdown-header">
                    <span>Notifikasi Sistem</span>
                    <a href="{{ route('settings.activity') }}" style="font-size:12px;font-weight:500;">Lihat Semua</a>
                </div>
                <div class="dropdown-body" id="notifList">
                    {{-- Populated by app.js --}}
                </div>
            </div>
        </div>

        {{-- User Profile Dropdown --}}
        <div class="dropdown-wrapper">
            <button type="button" class="user-menu-btn" id="userMenuToggle">
                <div class="avatar-circle">AR</div>
                <div class="user-info-mini">
                    <span class="name" id="topbarUserName">Andi Rahmat</span>
                    <span class="role" id="topbarUserRole">Procurement Lead</span>
                </div>
                <i data-lucide="chevron-down" style="width:14px;height:14px;color:var(--text-secondary);"></i>
            </button>
            <div class="dropdown-panel" id="userMenuPanel" style="width:220px;">
                <div class="dropdown-body">
                    <a href="{{ route('settings.profile') }}" class="dropdown-item">
                        <i data-lucide="user" style="width:16px;height:16px;"></i>
                        <span>Profil Pengguna</span>
                    </a>
                    <a href="{{ route('settings.system') }}" class="dropdown-item">
                        <i data-lucide="settings" style="width:16px;height:16px;"></i>
                        <span>Konfigurasi Sistem</span>
                    </a>
                    <a href="{{ route('settings.activity') }}" class="dropdown-item">
                        <i data-lucide="activity" style="width:16px;height:16px;"></i>
                        <span>Log Aktivitas</span>
                    </a>
                    <a href="{{ route('login') }}" class="dropdown-item" style="color:var(--red);">
                        <i data-lucide="log-out" style="width:16px;height:16px;"></i>
                        <span>Keluar</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
