@extends('layouts.admin')

@section('title','Tambah Guru')
@section('header','Tambah Guru')

@section('content')

<style>
.card-box{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
    max-width:900px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.input-group{
    display:flex;
    flex-direction:column;
    gap:6px;
}

.input-group label{
    font-weight:500;
    color:#555;
}

.input-group input{
    padding:12px 14px;
    border:1px solid #e0e0e0;
    border-radius:8px;
}

.password-box{
    border:1px solid #e0e0e0;
    border-radius:10px;
    padding:15px;
}

.radio{
    display:flex;
    gap:20px;
    margin-top:10px;
}

.btn-area{
    margin-top:25px;
    display:flex;
    gap:10px;
}

.btn-cancel{
    padding:10px 20px;
    border-radius:8px;
    border:1px solid #ddd;
    background:#f5f5f5;
}

.btn-save{
    padding:10px 25px;
    border-radius:8px;
    border:none;
    background:#6f42c1;
    color:white;
}
</style>

<div class="card-box">

<form>

<div class="form-grid">

    <!-- KIRI -->
    <div>

        <div class="input-group">
            <label>Nama Lengkap *</label>
            <input type="text" placeholder="Masukkan nama lengkap">
        </div>

        <br>

        <div class="input-group">
            <label>NIK / NIP *</label>
            <input type="text" placeholder="Masukkan NIK/NIP">
            <small>NIK/NIP akan digunakan sebagai username login</small>
        </div>

        <br>

        <div class="input-group">
            <label>No. WhatsApp *</label>
            <input type="text" placeholder="Contoh: 081234567890">
        </div>

    </div>

    <!-- KANAN -->
    <div>

        <label>Password *</label>
        <div class="password-box">

            <div class="radio">
                <label><input type="radio" checked> Auto Generate</label>
                <label><input type="radio"> Input Manual</label>
            </div>

            <br>
            <input type="text" value="Auto123456" style="width:100%">
        </div>

        <br>

        <label>Status *</label>
        <div class="radio">
            <label><input type="radio" checked> Aktif</label>
            <label><input type="radio"> Nonaktif</label>
        </div>

    </div>

</div>

<div class="btn-area">
    <a href="/guru" class="btn-cancel">Batal</a>
    <button class="btn-save">Simpan</button>
</div>

</form>

</div>

@endsection