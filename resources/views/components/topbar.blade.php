<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="btn-icon" id="sidebarToggle" title="Toggle Sidebar">
            <i data-lucide="menu" style="width:18px;height:18px;"></i>
        </button>
        <div class="topbar-title-group">
            <nav class="breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                @isset($breadcrumbs)
                    @foreach ($breadcrumbs as $crumb)
                        <span>/</span>
                        @if (isset($crumb['url']))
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
        <div class="period-pill" title="Perhitungan MOORA Terakhir">
            <i data-lucide="calendar" style="width:14px;height:14px;"></i>
            <span>
                @if (isset($topbarLatestCalculation) && $topbarLatestCalculation !== null)
                    Hitung: {{ $topbarLatestCalculation->calculated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}
                @else
                    Belum dihitung
                @endif
            </span>
        </div>

        {{-- Notification Dropdown --}}
        @php $notifItems = $topbarNotifications ?? []; @endphp
        <div class="dropdown-wrapper">
            <button type="button" class="btn-icon" id="notifToggle" title="Notifikasi">
                <i data-lucide="bell" style="width:18px;height:18px;"></i>
                @if (count($notifItems) > 0)
                    <span class="notif-badge">{{ count($notifItems) }}</span>
                @endif
            </button>
            <div class="dropdown-panel" id="notifPanel">
                <div class="dropdown-header">
                    <span>Notifikasi Stok &amp; MOORA</span>
                    <a href="{{ route('results.index') }}" style="font-size:12px;font-weight:500;">Hasil Prioritas</a>
                </div>
                <div class="dropdown-body">
                    @forelse ($notifItems as $notif)
                        <div class="dropdown-item">
                            <span class="badge badge-{{ $notif['type'] }}" style="margin-top:2px;">&bull;</span>
                            <div>
                                <div style="font-weight:600;color:var(--text-primary);">{{ $notif['title'] }}</div>
                                <div style="color:var(--text-secondary);font-size:12px;">{{ $notif['desc'] }}</div>
                                <div style="color:var(--text-secondary);font-size:11px;margin-top:2px;">{{ $notif['meta'] }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="dropdown-item" style="color:var(--text-secondary);">
                            Belum ada notifikasi terbaru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- User Profile Dropdown --}}
        @auth
            <div class="dropdown-wrapper">
                <button type="button" class="user-menu-btn" id="userMenuToggle">
                    <div class="avatar-circle">{{ auth()->user()->initials() }}</div>
                    <div class="user-info-mini">
                        <span class="name">{{ auth()->user()->name }}</span>
                        <span class="role">{{ auth()->user()->role->label() }}</span>
                    </div>
                    <i data-lucide="chevron-down" style="width:14px;height:14px;color:var(--text-secondary);"></i>
                </button>
                <div class="dropdown-panel" id="userMenuPanel" style="width:230px;">
                    <div class="dropdown-header" style="flex-direction:column;align-items:flex-start;gap:2px;">
                        <span>{{ auth()->user()->name }}</span>
                        <span style="font-size:11.5px;font-weight:400;color:var(--text-secondary);">
                            {{ auth()->user()->role->label() }} &bull; {{ auth()->user()->username }}
                        </span>
                    </div>
                    <div class="dropdown-body">
                        <a href="{{ route('dashboard') }}" class="dropdown-item">
                            <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('results.index') }}" class="dropdown-item">
                            <i data-lucide="bar-chart-2" style="width:16px;height:16px;"></i>
                            <span>Hasil Prioritas</span>
                        </a>
                        <a href="{{ route('history.index') }}" class="dropdown-item">
                            <i data-lucide="history" style="width:16px;height:16px;"></i>
                            <span>Riwayat Perhitungan</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="dropdown-item" style="width:100%;background:none;border:none;color:var(--red);text-align:left;">
                                <i data-lucide="log-out" style="width:16px;height:16px;"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endauth
    </div>
</header>
