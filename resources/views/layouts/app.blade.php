<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &mdash; SPK PRIORITY PROCUREMENT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/print.css') }}">
    @stack('styles')
</head>
<body>
    <div class="app-wrapper" id="appWrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        @include('components.sidebar')

        <div class="main-container">
            @include('components.topbar', ['breadcrumbs' => $breadcrumbs ?? []])

            <main class="page-content">
                @if (session('success'))
                    <div class="flash-alert flash-success" role="status">
                        <i data-lucide="check-circle-2" style="width:18px;height:18px;flex-shrink:0;margin-top:1px;"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flash-alert flash-error" role="alert">
                        <i data-lucide="alert-circle" style="width:18px;height:18px;flex-shrink:0;margin-top:1px;"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flash-alert flash-error" role="alert">
                        <i data-lucide="alert-triangle" style="width:18px;height:18px;flex-shrink:0;margin-top:1px;"></i>
                        <div>
                            <strong>Periksa kembali input Anda:</strong>
                            <ul style="margin:4px 0 0 18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
