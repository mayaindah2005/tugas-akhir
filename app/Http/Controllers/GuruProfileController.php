<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class GuruProfileController extends Controller
{
    public function index()
    {
        $guru = Auth::user();
        return view('guru.profile', compact('guru'));
    }

    public function update(Request $request)
    {
        /** @var User $guru */
        $guru = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email,' . $guru->id,
            'nomor_wa' => 'required|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $guru->name = $request->name;
        $guru->email = $request->email;
        $guru->nomor_wa = $request->nomor_wa;

        if ($request->filled('password')) {
            $guru->password = $request->password;
        }

        $guru->save();

        return redirect()->route('guru.profile')->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
