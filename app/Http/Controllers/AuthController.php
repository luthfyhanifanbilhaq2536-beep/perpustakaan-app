<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan Form Registrasi
    public function showRegister() {
        return view('auth.register');
    }

    // Proses Registrasi
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'anggota', // Default tetap anggota
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Menampilkan Form Login
    public function showLogin() {
        // Jika user sudah login, jangan biarkan masuk ke halaman login lagi
        if (Auth::check()) {
            return Auth::user()->role == 'staf' ? redirect('/') : redirect('/books');
        }
        return view('auth.login');
    }

    // Proses Login
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Logika pengalihan halaman yang lebih rapi
            if (Auth::user()->role == 'staf') {
                return redirect()->intended('/')->with('success', 'Halo Staf! Selamat bertugas.');
            }
            return redirect()->intended('/books')->with('success', 'Selamat datang kembali!');
        }

        // Jika gagal, kembali dengan input agar email tidak hilang
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->withInput($request->only('email'));
    }

    // Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}