@extends('layouts.app', ['breadcrumbs' => [['label' => 'Pengaturan'], ['label' => 'Profil Pengguna']]])

@section('title', 'Profil Pengguna')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Profil Pengguna</h1>
        <p class="page-subtitle">Informasi akun dan hak akses pengguna pada sistem</p>
    </div>
</div>

<div class="grid grid-3">
    <div class="card">
        <div class="card-body" style="text-align:center;">
            <div class="avatar-circle" style="width:72px;height:72px;font-size:24px;margin:0 auto 12px;">AR</div>
            <h3 style="font-size:17px;font-weight:700;">Andi Rahmat</h3>
            <p style="color:var(--text-secondary);font-size:13px;margin-bottom:12px;">Procurement Lead &bull; Plant Karawang</p>
            <span class="badge badge-info">Role: Administrator</span>
        </div>
    </div>

    <div class="card" style="grid-column: span 2;">
        <div class="card-body">
            <div class="tabs-nav">
                <button type="button" class="tab-btn active" data-tab="profInfo">Informasi Profil</button>
                <button type="button" class="tab-btn" data-tab="profSec">Keamanan Akun</button>
            </div>
            <div class="tab-pane active" id="profInfo">
                <div class="grid grid-2">
                    <div class="form-group"><label class="form-label">Nama Lengkap</label><input type="text" class="form-control-full" value="Andi Rahmat"></div>
                    <div class="form-group"><label class="form-label">Username</label><input type="text" class="form-control-full" value="andi.rahmat"></div>
                    <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-control-full" value="admin@procurement.co.id"></div>
                    <div class="form-group"><label class="form-label">Departemen</label><input type="text" class="form-control-full" value="Procurement &amp; Supply Chain"></div>
                </div>
                <button type="button" class="btn btn-primary" onclick="Swal.fire('Tersimpan', 'Profil pengguna diperbarui.', 'success')">Simpan Perubahan</button>
            </div>
            <div class="tab-pane" id="profSec">
                <div class="form-group"><label class="form-label">Password Saat Ini</label><input type="password" class="form-control-full"></div>
                <div class="form-group"><label class="form-label">Password Baru</label><input type="password" class="form-control-full"></div>
                <button type="button" class="btn btn-primary" onclick="Swal.fire('Berhasil', 'Password berhasil diubah.', 'success')">Ubah Password</button>
            </div>
        </div>
    </div>
</div>
@endsection
