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

        // Secara default role adalah 'anggota'
        // Jika ingin membuat Admin pertama via Register, ganti 'anggota' jadi 'staf' sementara
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'anggota', 
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Menampilkan Form Login
    public function showLogin() {
        return view('auth.login');
    }

    // Proses Login
   public function login(Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // Auth::attempt akan otomatis mengecek password yang di-hash tadi
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        // Logika pengalihan halaman
        if (Auth::user()->role == 'staf') {
            return redirect('/')->with('success', 'Halo Staf!');
        }
        return redirect('/books');
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
}

    // Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}