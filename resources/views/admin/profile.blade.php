@extends('layouts.admin')

@section('title','Profil Admin')
@section('header','Profil Admin')

@section('content')

<style>
.card-box{
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
    max-width:700px;
}
.form-group{
    margin-bottom:18px;
    display:flex;
    flex-direction:column;
    gap:6px;
}
label{
    font-weight:500;
    color:#555;
    font-size:14px;
}
input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
}
input:focus{
    border-color:#1e73e8;
}
.btn-area{
    display:flex;
    gap:10px;
    margin-top:20px;
}
.btn{
    background:#1e73e8;
    color:white;
    padding:12px 25px;
    border:none;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
    display:inline-block;
    text-decoration:none;
    transition:.2s;
}
.btn:hover{background:#155cb0;}

.alert{
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    font-size:14px;
}
.alert-error{background:#f8d7da; color:#721c24; border: 1px solid #f5c6cb;}
.alert-success{background:#d4edda; color:#155724; border: 1px solid #c3e6cb;}
</style>

<div class="card-box">
    <h3 style="margin-bottom:10px; color:#123a6b;">Informasi Profil Admin</h3>
    <p style="color:#777; font-size:13px; margin-bottom:20px;">Silakan perbarui nama, username, nomor WhatsApp (untuk menerima notifikasi peminjaman/pengembalian), serta kata sandi Anda di sini.</p>

    @if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Display Validation Errors -->
    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap *</label>
            <input type="text" name="name" value="{{ old('name', $admin->name) }}" required>
        </div>

        <div class="form-group">
            <label>Username / Email *</label>
            <input type="text" name="email" value="{{ old('email', $admin->email) }}" required>
        </div>

        <div class="form-group">
            <label>No WhatsApp (Untuk Notifikasi Fonnte) *</label>
            <input type="text" name="nomor_wa" value="{{ old('nomor_wa', $admin->nomor_wa) }}" required>
            <small style="color:#777; font-size:11px;">Pastikan nomor aktif dan diawali dengan '08...' atau '628...'.</small>
        </div>

        <hr style="margin:20px 0; border:0; border-top:1px solid #eee;">
        
        <h4 style="margin-bottom:15px; color:#333;">Ubah Password</h4>
        <div class="form-group">
            <label>Password Baru (Opsional)</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
            <small style="color:#777; font-size:11px;">Minimal 6 karakter jika ingin mengganti password.</small>
        </div>

        <div class="btn-area">
            <button type="submit" class="btn">Simpan Perubahan</button>
        </div>
    </form>
</div>

@endsection
