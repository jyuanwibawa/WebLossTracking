<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna.
     *
     * @return \Illuminate\View\View
     */
    public function showProfile()
    {
        // Ambil data pengguna yang sedang login
        $user = Auth::user();

        // Mengarahkan ke view 'profile.blade.php'
        return view('layouts/profile', ['user' => $user]);
    }

    /**
     * Memproses pembaruan data profil dan kata sandi.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Validasi informasi profil dasar (nama dan email)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        // Perbarui nama dan email pengguna
        $user->fill($request->only('name', 'email'));

        // 2. Proses pembaruan kata sandi HANYA jika kolom kata sandi baru diisi
        if ($request->filled('new_password')) {
            // Validasi untuk kata sandi
            $request->validate([
                'current_password' => ['required', 'string'],
                'new_password' => ['required', 'string', Password::min(8)->mixedCase(), 'confirmed'],
            ]);

            // Verifikasi kecocokan kata sandi saat ini
            if (!Hash::check($request->current_password, $user->password)) {
                // Jika tidak cocok, kirimkan error validasi
                throw ValidationException::withMessages([
                    'current_password' => 'Kata sandi saat ini yang Anda masukkan tidak cocok.',
                ]);
            }

            // Jika cocok, hash dan perbarui dengan kata sandi baru
            $user->password = Hash::make($request->new_password);
        }

        // Simpan semua perubahan (nama, email, dan/atau kata sandi) ke database
        $user->save();

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Menghapus akun pengguna secara permanen.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Logout pengguna terlebih dahulu
        Auth::logout();

        // Hapus data pengguna dari database
        if ($user->delete()) {
            // Invalidate session untuk keamanan dan mencegah session fixation
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Arahkan ke halaman utama dengan pesan sukses
            return redirect('/')->with('success', 'Akun Anda telah berhasil dihapus.');
        }

        // Jika gagal, kembali dengan pesan error
        return back()->with('error', 'Gagal menghapus akun.');
    }
}
