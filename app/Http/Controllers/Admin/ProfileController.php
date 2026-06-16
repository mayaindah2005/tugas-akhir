<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Show the admin profile form.
     */
    public function index()
    {
        $admin = Auth::user();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Update the admin profile information.
     */
    public function update(Request $request)
    {
        /** @var User $admin */
        $admin = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email,' . $admin->id,
            'nomor_wa' => 'required|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->nomor_wa = $request->nomor_wa;

        if ($request->filled('password')) {
            $admin->password = $request->password; // Using mutator from User model or hashing here if no mutator exists
        }

        $admin->save();

        return redirect()->route('admin.profile')->with('success', 'Profil Admin berhasil diperbarui.');
    }
}
