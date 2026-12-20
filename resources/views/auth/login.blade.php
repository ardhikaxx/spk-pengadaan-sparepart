@extends('layouts.auth')

@section('title', 'Masuk')

@push('styles')
<style>
    .login-wrapper {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        background-color: var(--white);
    }
    .login-branding {
        background-color: var(--navy-dark);
        color: var(--white);
        padding: 48px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .brand-badge {
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }
    .brand-logo-lg {
        width: 44px;
        height: 44px;
        border-radius: var(--radius-md);
        background-color: var(--blue-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
    }
    .branding-hero {
        margin: 40px 0;
    }
    .branding-hero h1 {
        font-size: 30px;
        font-weight: 700;
        line-height: 1.28;
        margin-bottom: 14px;
    }
    .branding-hero p {
        color: rgba(255,255,255,0.78);
        font-size: 14.5px;
        line-height: 1.65;
        max-width: 460px;
    }
    .branding-illustration {
        margin-top: 32px;
        padding: 20px;
        background-color: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: var(--radius-lg);
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }
    .illus-box {
        padding: 14px;
        background-color: rgba(255,255,255,0.06);
        border-radius: var(--radius-md);
        text-align: center;
    }
    .illus-box span {
        display: block;
        font-size: 12px;
        margin-top: 8px;
        color: rgba(255,255,255,0.88);
        font-weight: 500;
    }
    .login-form-area {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 24px;
        background-color: var(--bg-main);
    }
    .login-card {
        width: 100%;
        max-width: 430px;
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 36px;
        box-shadow: var(--shadow-md);
    }
    .password-wrap {
        position: relative;
    }
    .password-toggle {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: var(--text-secondary);
        cursor: pointer;
        display: flex;
        align-items: center;
    }
    .role-note {
        margin-top: 14px;
        font-size: 12px;
        color: var(--text-secondary);
        text-align: center;
    }
    .demo-box {
        margin-top: 18px;
        padding: 12px 14px;
        background-color: var(--blue-light);
        border: 1px solid #F0CFA3;
        border-radius: var(--radius-sm);
        font-size: 12px;
        color: var(--navy-dark);
    }
    .demo-account-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: 6px;
    }
    .demo-fill-btn {
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        padding: 3px 8px;
        font-size: 11px;
        font-weight: 600;
        color: var(--navy-dark);
        cursor: pointer;
    }
    .demo-fill-btn:hover {
        border-color: var(--blue-primary);
        color: var(--blue-primary);
    }
    @media (max-width: 900px) {
        .login-wrapper { grid-template-columns: 1fr; }
        .login-branding { display: none; }
    }
</style>
@endpush

@section('content')
<div class="login-wrapper">
    <div class="login-branding">
        <div class="brand-badge">
            <div class="brand-logo-lg">SPK</div>
            <div>
                <div style="font-weight:700;font-size:16px;letter-spacing:0.4px;">SPK PRIORITY PROCUREMENT</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.68);">SPK MOORA &bull; Berbasis Data SAP</div>
            </div>
        </div>

        <div class="branding-hero">
            <h1>Prioritas pengadaan sparepart, tanpa tebak-tebakan.</h1>
            <p>
                Sistem pendukung keputusan pemilihan prioritas pengadaan sparepart menggunakan metode
                <strong>MOORA (Multi-Objective Optimization on the Basis of Ratio Analysis)</strong>
                berbasis data stok, ROP, lead time, riwayat pemakaian, dan harga satuan dari SAP.
            </p>

            <div class="branding-illustration">
                <div class="illus-box">
                    <i data-lucide="database" style="width:26px;height:26px;color:#ffd275;"></i>
                    <span>Data SAP Manual</span>
                </div>
                <div class="illus-box">
                    <i data-lucide="calculator" style="width:26px;height:26px;color:#e3a587;"></i>
                    <span>Langkah MOORA</span>
                </div>
                <div class="illus-box">
                    <i data-lucide="bar-chart-2" style="width:26px;height:26px;color:#db5a42;"></i>
                    <span>Prioritas PR</span>
                </div>
            </div>
        </div>

        <div style="font-size:12px;color:rgba(255,255,255,0.58);display:flex;justify-content:space-between;">
            <span>Tugas Akhir &middot; Sistem Pendukung Keputusan</span>
            <span>Metode MOORA</span>
        </div>
    </div>

    <div class="login-form-area">
        <div class="login-card">
            <h2 style="font-size:22px;font-weight:700;margin-bottom:6px;">Masuk</h2>
            <p style="color:var(--text-secondary);font-size:13.5px;margin-bottom:22px;">
                Masuk untuk mengelola data sparepart dan prioritas pengadaan divisi.
            </p>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="username">Nama pengguna</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control-full"
                        placeholder="Masukkan username atau email"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                    >
                    @error('username')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Kata sandi</label>
                    <div class="password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control-full"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="password-toggle" id="togglePassword" title="Tampilkan/Sembunyikan Kata Sandi">
                            <i data-lucide="eye" style="width:18px;height:18px;"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;font-size:13px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;padding:11px;">
                    <i data-lucide="log-in" style="width:18px;height:18px;"></i>
                    <span>Masuk</span>
                </button>

                <p class="role-note">
                    Akses tunggal divisi untuk input data SAP, perhitungan MOORA, dan ekspor prioritas pengadaan.
                </p>
            </form>

            <div class="demo-box">
                <div style="font-weight:700;margin-bottom:4px;">Akun Divisi</div>
                <div class="demo-account-row">
                    <span><strong>Staf Pengadaan Divisi:</strong> <code>staf</code> / <code>staf1234</code></span>
                    <button type="button" class="demo-fill-btn" data-fill-user="staf" data-fill-pass="staf1234">Isi</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) window.lucide.createIcons();

    const pwdInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePassword');
    if (toggleBtn && pwdInput) {
        toggleBtn.addEventListener('click', () => {
            const isPwd = pwdInput.type === 'password';
            pwdInput.type = isPwd ? 'text' : 'password';
            toggleBtn.innerHTML = `<i data-lucide="${isPwd ? 'eye-off' : 'eye'}" style="width:18px;height:18px;"></i>`;
            if (window.lucide) window.lucide.createIcons();
        });
    }

    document.querySelectorAll('[data-fill-user]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('username').value = btn.dataset.fillUser;
            document.getElementById('password').value = btn.dataset.fillPass;
        });
    });
});
</script>
@endpush
