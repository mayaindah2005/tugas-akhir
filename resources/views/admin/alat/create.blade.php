@extends('layouts.admin')
@section('title','Tambah Alat')
@section('header','Tambah Alat')

@section('content')

<style>
.form-card{
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
}
.form-grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:30px;
}
.input-group{margin-bottom:20px}
.input-group label{font-weight:500;display:block;margin-bottom:6px}
.input-group input,
.input-group select,
.input-group textarea{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
}
.upload-box{
    border:2px dashed #d9d9d9;
    border-radius:12px;
    text-align:center;
    padding:35px;
    color:#888;
}
.btn{
    padding:12px 25px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
.btn-cancel{background:#eee}
.btn-save{background:#6c4cff;color:white}
.btn-area{display:flex;gap:10px;justify-content:end;margin-top:20px}
</style>

<div class="form-card">

    <h3 style="margin-bottom:25px">← Tambah Alat</h3>

    <form>
        <div class="form-grid">

            <!-- KIRI -->
            <div>
                <div class="input-group">
                    <label>Nama Alat *</label>
                    <input type="text" placeholder="Masukkan nama alat">
                </div>

                <div class="input-group">
                    <label>Kategori *</label>
                    <select>
                        <option>Pilih kategori</option>
                        <option>Elektronik</option>
                        <option>Alat Praktikum</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Kondisi *</label>
                    <select>
                        <option>Pilih kondisi</option>
                        <option>Baik</option>
                        <option>Rusak</option>
                    </select>
                </div>
            </div>

            <!-- KANAN -->
            <div>
                <div class="input-group">
                    <label>Kode Alat *</label>
                    <input type="text" placeholder="Contoh: LAB-001">
                </div>

                <div class="input-group">
                    <label>Stok *</label>
                    <input type="number" value="0">
                </div>

                <div class="input-group">
                    <label>Foto Alat</label>
                    <div class="upload-box">
                        Klik untuk upload foto<br>
                        JPG, PNG (Max 2MB)
                    </div>
                </div>
            </div>

        </div>

        <div class="input-group">
            <label>Deskripsi</label>
            <textarea rows="3" placeholder="Deskripsi alat (opsional)"></textarea>
        </div>

        <div class="btn-area">
            <button class="btn btn-cancel">Batal</button>
            <button class="btn btn-save">Simpan</button>
        </div>

    </form>
</div>

@endsection