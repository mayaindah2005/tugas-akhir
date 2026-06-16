@extends('layouts.admin')

@section('title','Edit Guru')
@section('header','Edit Data Guru')

@section('content')

<style>
.card-box{
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
    max-width:700px;
}
.form-group{margin-bottom:18px}
label{font-weight:500}
input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
}
.btn{
    background:#6f42c1;
    color:white;
    padding:12px 20px;
    border:none;
    border-radius:8px;
}
</style>

<div class="card-box">
    <h3>Edit Data Guru</h3>
    <p>Silakan ubah data guru di bawah ini.</p>

    <form action="{{ route('guru.update',$id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" value="Nama Guru">
        </div>

        <div class="form-group">
            <label>NIK / NIP</label>
            <input type="text" value="1234567890">
        </div>

        <div class="form-group">
            <label>No WhatsApp</label>
            <input type="text" value="08123456789">
        </div>

        <button class="btn">Update Data</button>
    </form>
</div>

@endsection