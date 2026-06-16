<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        // dummy data sementara
        $pending = [
            ['id'=>1,'nama'=>'Maya Sari','alat'=>'Laptop Asus X441','jumlah'=>'2 unit','pinjam'=>'10 Mei 2025','kembali'=>'12 Mei 2025','keperluan'=>'Praktikum TIK'],
            ['id'=>2,'nama'=>'Budi Santoso','alat'=>'Proyektor Epson EB-X05','jumlah'=>'1 unit','pinjam'=>'10 Mei 2025','kembali'=>'11 Mei 2025','keperluan'=>'Presentasi'],
        ];

        $history = [
            ['nama'=>'Andi Pratama','alat'=>'Kamera Canon EOS 2000D','jumlah'=>'1 unit','pinjam'=>'11 Mei 2025','kembali'=>'13 Mei 2025','keperluan'=>'Dokumentasi','status'=>'Disetujui'],
        ];

        return view('admin.approval.index', compact('pending','history'));
    }

    public function approve($id)
    {
        return redirect()->route('approval.index')->with('success','Peminjaman disetujui');
    }

    public function reject($id)
    {
        return redirect()->route('approval.index')->with('success','Peminjaman ditolak');
    }
}