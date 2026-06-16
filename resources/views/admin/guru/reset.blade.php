@extends('layouts.admin')

@section('title','Reset Password Guru')
@section('header','Reset Password Guru')

@section('content')

<style>
.card-box{
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
    max-width:600px;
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
    background:#0d6efd;
    color:white;
    padding:12px 20px;
    border:none;
    border-radius:8px;
}
</style>

<div class="card-box">
    <h3>Reset Password Guru</h3>
    <p>Masukkan password baru untuk akun guru.</p>

   <form action="{{ route('guru.reset.password.update',1) }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" placeholder="Masukkan password baru">
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" placeholder="Ulangi password baru">
        </div>

        <button class="btn">Reset Password</button>
    </form>
</div>

@endsection