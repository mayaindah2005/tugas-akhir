<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = [
            [
                'tipe' => 'success',
                'judul' => 'Pengajuan peminjaman "Laptop Asus X441" telah disetujui.',
                'tanggal' => '10 Mei 2025, 10:30'
            ],
            [
                'tipe' => 'warning',
                'judul' => 'H-1 Pengembalian "Proyektor Epson EB-X05". Harap segera dikembalikan.',
                'tanggal' => '16 Mei 2025, 09:00'
            ],
            [
                'tipe' => 'info',
                'judul' => 'Pengembalian "Kamera Canon EOS 1200D" sedang dalam verifikasi Petugas Lab.',
                'tanggal' => '12 Mei 2025, 14:20'
            ],
            [
                'tipe' => 'danger',
                'judul' => 'Pengajuan peminjaman "Mikroskop Binokuler" ditolak.',
                'tanggal' => '20 Apr 2025, 11:15'
            ],
            [
                'tipe' => 'success',
                'judul' => 'Pengembalian "Alat Praktikum Listrik" telah disetujui. Terima kasih.',
                'tanggal' => '5 Mei 2025, 15:45'
            ],
        ];

        return view('notifikasi.index', compact('notifikasi'));
    }
}