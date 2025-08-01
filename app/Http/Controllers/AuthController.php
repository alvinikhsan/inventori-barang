<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
   public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $credentials = $request->only('username', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // Arahkan sesuai role dari database
        if ($user->role === 'manager') {
            return redirect('/dashboard'); // manager hanya bisa akses dashboard dan laporan
        } else {
            return redirect('/dashboard'); // pegawai bisa akses semua menu
        }
    }

    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ])->withInput();
}

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // Tampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users',
        'email'    => 'required|email|unique:users',
        'password' => 'required|string|min:6|confirmed',
        'role'     => 'required|in:pegawai' // hanya izinkan role pegawai
    ]);

    // Cegah email manager didaftarkan oleh user
    if (strtolower($request->email) === 'manager@jaylatech.id') {
        return back()->withErrors(['email' => 'Email ini tidak bisa digunakan untuk registrasi.'])->withInput();
    }

    User::create([
        'name'     => $request->name,
        'username' => $request->username,
        'email'    => $request->email,
        'password' => bcrypt($request->password),
        'role'     => $request->role,
    ]);

    return redirect()->route('login')->with('success', 'Akun berhasil dibuat. Silakan login.');
}
}
