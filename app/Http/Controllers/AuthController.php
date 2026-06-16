<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // ambil input dari form
        $email = $request->email;
        $password = $request->password;

        // 🔥 cek user ada atau tidak di database
        $user = User::where('email', $email)->first();

        // jika user tidak ada
        if (!$user) {
            return back()->with('error','Email tidak ditemukan');
        }

        // 🔥 cek password cocok atau tidak (manual check)
        if (!Hash::check($password, $user->password)) {
            return back()->with('error','Password salah');
        }

        // 🔥 kalau lolos → paksa login
        Auth::login($user);

        // regenerate session
        $request->session()->regenerate();

        // redirect sesuai role
        if ($user->role == 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/guru/dashboard');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}