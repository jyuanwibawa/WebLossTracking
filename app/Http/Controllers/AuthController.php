<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    /**
     * Menampilkan view untuk form pendaftaran.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Menampilkan view untuk form login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses pendaftaran user baru.
     */
    public function register(Request $request)
    {
        // 1. Validasi input dari form pendaftaran.
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Membuat user baru di database.
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. Mengalihkan ke halaman login dengan pesan sukses.
        // Pengguna tidak langsung di-login setelah register.
        return redirect('/login')->with('success', 'Pendaftaran berhasil! Silakan login untuk melanjutkan.');
    }

    /**
     * Memproses otentikasi (login) user.
     */
    public function login(Request $request)
    {
        // 1. Validasi input dari form login.
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 2. Mencoba untuk melakukan login.
        if (Auth::attempt($credentials)) {
            // Jika login berhasil, regenerate session untuk mencegah session fixation.
            $request->session()->regenerate();

            // 3. Mengalihkan ke halaman 'app' setelah login berhasil.
            return redirect()->intended('/dashboard');
        }

        // 4. Jika login gagal, kembali ke halaman login dengan pesan error.
        return back()->withErrors([
            'username' => 'Username atau Password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    /**
     * Mengakhiri sesi user (logout).
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
