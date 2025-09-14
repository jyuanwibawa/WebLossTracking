<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna.
     */
    public function showProfile()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();
        return view('layouts/profile', ['user' => $user]);
    }

    /**
     * Memproses pembaruan data profil.
     */
    public function updateProfile(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
        ]);

        // Cari user yang sedang login dan perbarui datanya
        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
