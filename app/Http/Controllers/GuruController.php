<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuruController extends Controller
{
    // halaman tabel guru
    public function index()
    {
        return view('admin.guru.index');
    }

    // halaman tambah guru
    public function create()
    {
        return view('admin.guru.create');
    }

    // 🔑 HALAMAN RESET PASSWORD
    public function formResetPassword($id)
    {
        return view('admin.guru.reset', compact('id'));
    }

    // proses reset password
    public function resetPassword(Request $request, $id)
    {
        return redirect()->route('guru')
            ->with('success','Password berhasil direset');
    }

    // ✏️ HALAMAN EDIT GURU  <<< INI YG BELUM ADA
    public function edit($id)
    {
        return view('admin.guru.edit', compact('id'));
    }

    // proses update guru (sementara redirect dulu)
    public function update(Request $request, $id)
    {
        return redirect('/guru')
            ->with('success','Data guru berhasil diupdate');
    }
}