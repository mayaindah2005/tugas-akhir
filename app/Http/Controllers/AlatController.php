<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        // 🔥 DATA ALAT
        $alat = [
            (object)[
                'nama' => 'Camera',
                'Jumlah' => '5',
                'Stok' => 'Tersedia',
                'gambar' => 'Camera.jpeg'
            ],
            (object)[
                'nama' => 'Chromebook',
                'Jumlah' => '22',
                'Stok' => 'Tersedia',
                'gambar' => 'Chrombook.jpeg'
            ],
            (object)[
                'nama' => 'Hansad',
                'Jumlah' => '3',
                'Stok' => 'Tidak Tersedia',
                'gambar' => 'Hansad.jpeg'
            ],
            (object)[
                'nama' => 'infokus',
                'Jumlah' => '5',
                'Stok' => 'Tersedia',
                'gambar' => 'infokus.jpeg'
            ],
            (object)[
                'nama' => 'lampu laiting Kecil',
                'Jumlah' => '1',
                'Stok' => 'Tidak Tersedia',
                'gambar' => 'lampu laiting 1.jpeg'
            ],
            (object)[
                'nama' => 'lampu laiting Besar',
                'Jumlah' => '1',
                'Stok' => 'Tersedia',
                'gambar' => 'lampu laiting.jpeg'
            ],
            (object)[
                'nama' => 'Pc Lama',
                'Jumlah' => '15',
                'Stok' => 'Tersedia',
                'gambar' => 'Pc Lab.jpeg'
            ],
            (object)[
                'nama' => 'Pc Baru',
                'Jumlah' => '24',
                'Stok' => 'Tersedia',
                'gambar' => 'Pc Rps.jpeg'
            ],
            (object)[
                'nama' => 'Tripod Besar',
                'Jumlah' => '1',
                'Stok' => 'Tidak Tersedia',
                'gambar' => 'Tripod.jpeg'
            ],
            (object)[
                'nama' => 'Tripod Kecil',
                'Jumlah' => '1',
                'Stok' => 'Tersedia',
                'gambar' => 'Tripod123.jpeg'
            ],
            (object)[
                'nama' => 'TV',
                'Jumlah' => '1',
                'Stok' => 'Tersedia',
                'gambar' => 'TV.jpeg'
            ],
        ];

        // 🔥 SEARCH FEATURE
        $keyword = $request->search;

        if ($keyword) {
            $alat = array_filter($alat, function ($item) use ($keyword) {
                return stripos($item->nama, $keyword) !== false;
            });
        }

        return view('alat.index', compact('alat'));
    }
}