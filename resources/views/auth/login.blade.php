@extends('layouts.auth')

@section('title', 'Login')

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
        font-size: 18px;
    }
    .branding-hero {
        margin: 40px 0;
    }
    .branding-hero h1 {
        font-size: 28px;
        font-weight: 700;
        line-height: 1.3;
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
        padding: 24px;
        background-color: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: var(--radius-lg);
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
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
        color: rgba(255,255,255,0.85);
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
    .demo-box {
        margin-top: 20px;
        padding: 12px 14px;
        background-color: var(--blue-light);
        border: 1px solid #BFDBFE;
        border-radius: var(--radius-sm);
        font-size: 12.5px;
        color: var(--navy-dark);
    }
    .field-error {
        color: var(--red);
        font-size: 12px;
        margin-top: 4px;
        display: none;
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
                <div style="font-size:12px;color:rgba(255,255,255,0.65);">Enterprise Decision Support System</div>
            </div>
        </div>

        <div class="branding-hero">
            <h1>Sistem Pendukung Keputusan Prioritas Pengadaan Sparepart Berbasis SAP</h1>
            <p>
                Evaluasi kebutuhan pengadaan sparepart secara objektif menggunakan metode
                <strong>MOORA (Multi-Objective Optimization on the Basis of Ratio Analysis)</strong>
                yang terintegrasi dengan data Material Master, Stock Overview, dan Consumption SAP.
            </p>

            <div class="branding-illustration">
                <div class="illus-box">
                    <i data-lucide="factory" style="width:28px;height:28px;color:#60A5FA;"></i>
                    <span>Industrial Plant</span>
                </div>
                <div class="illus-box">
                    <i data-lucide="package-search" style="width:28px;height:28px;color:#34D399;"></i>
                    <span>SAP Inventory</span>
                </div>
                <div class="illus-box">
                    <i data-lucide="bar-chart-3" style="width:28px;height:28px;color:#FBBF24;"></i>
                    <span>MOORA Ranking</span>
                </div>
            </div>
        </div>

        <div style="font-size:12px;color:rgba(255,255,255,0.55);display:flex;justify-content:space-between;">
            <span>PT Industri Manufaktur Nusantara</span>
            <span>Versi 1.0.0</span>
        </div>
    </div>

    <div class="login-form-area">
        <div class="login-card">
            <h2 style="font-size:22px;font-weight:700;margin-bottom:6px;">Selamat Datang Kembali</h2>
            <p style="color:var(--text-secondary);font-size:13.5px;margin-bottom:24px;">
                Silakan masuk untuk mengakses sistem prioritas pengadaan sparepart
            </p>

            <form id="loginForm" novalidate>
                <div class="form-group">
                    <label class="form-label" for="username">Username atau Email</label>
                    <input type="text" id="username" class="form-control-full" placeholder="admin@procurement.co.id" value="admin@procurement.co.id">
                    <div class="field-error" id="usernameError">Username atau email wajib diisi.</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="password-wrap">
                        <input type="password" id="password" class="form-control-full" placeholder="Masukkan password" value="demo1234">
                        <button type="button" class="password-toggle" id="togglePassword" title="Tampilkan/Sembunyikan Password">
                            <i data-lucide="eye" style="width:18px;height:18px;"></i>
                        </button>
                    </div>
                    <div class="field-error" id="passwordError">Password minimal 4 karakter.</div>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;font-size:13px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" id="rememberMe" checked>
                        <span>Ingat saya</span>
                    </label>
                    <a href="javascript:void(0)" id="forgotPwdLink">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;padding:11px;">
                    <i data-lucide="log-in" style="width:18px;height:18px;"></i>
                    <span>Masuk ke Sistem</span>
                </button>
            </form>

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
    toggleBtn.addEventListener('click', () => {
        const isPwd = pwdInput.type === 'password';
        pwdInput.type = isPwd ? 'text' : 'password';
        toggleBtn.innerHTML = `<i data-lucide="${isPwd ? 'eye-off' : 'eye'}" style="width:18px;height:18px;"></i>`;
        if (window.lucide) window.lucide.createIcons();
    });

    document.getElementById('forgotPwdLink').addEventListener('click', () => {
        Swal.fire({
            icon: 'info',
            title: 'Reset Password',
            text: 'Silakan hubungi IT Administrator SAP untuk melakukan reset password akun Anda.',
            confirmButtonColor: '#2563A6'
        });
    });

    document.getElementById('loginForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const user = document.getElementById('username').value.trim();
        const pass = document.getElementById('password').value.trim();
        const uErr = document.getElementById('usernameError');
        const pErr = document.getElementById('passwordError');

        uErr.style.display = user ? 'none' : 'block';
        pErr.style.display = pass.length >= 4 ? 'none' : 'block';

        if (!user || pass.length < 4) return;

        if ((user === 'admin@procurement.co.id' || user === 'admin') && pass === 'demo1234') {
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil',
                text: 'Mengalihkan ke Dashboard SPK Priority Procurement...',
                timer: 1000,
                showConfirmButton: false
            }).then(() => {
                window.location.href = "{{ route('dashboard') }}";
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Kredensial Tidak Sesuai',
                text: 'Username/email atau password yang Anda masukkan salah.',
                confirmButtonColor: '#2563A6'
            });
        }
    });
});
</script>
@endpush
