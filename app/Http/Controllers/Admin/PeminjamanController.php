<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PeminjamanController extends Controller
{
    // ADMIN
    public function index(){
        return view('admin.verifikasi.index');
    }

    public function verifikasi($id){}
    public function kembali($id){}
    public function laporan(){
        return view('admin.laporan.index');
    }

    // GURU
    public function formPinjam(){
        return view('guru.pinjam.index');
    }

    public function storePinjam(){}
    public function riwayat(){
        return view('guru.riwayat.index');
    }
}