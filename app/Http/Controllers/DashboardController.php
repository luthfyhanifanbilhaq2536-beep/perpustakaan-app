<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // WAJIB TAMBAHKAN INI

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Data untuk UI Anggota (Progress Bar Peminjaman)
        // Kita hitung jumlah pinjaman aktif milik user yang sedang login
        $myActiveLoansCount = Loan::where('user_id', $user->id)
                                  ->where('status', 'borrowed')
                                  ->count();

        // 2. Data Ringkasan untuk Statistik Staf
        $totalBooks = Book::sum('stock');
        $totalUsers = User::where('role', 'anggota')->count();
        $totalLoans = Loan::where('status', 'borrowed')->count();
        
        // Ambil 5 riwayat peminjaman terbaru untuk tabel staf
        $latestLoans = Loan::with(['user', 'book'])->latest()->take(5)->get();

        // 3. Data Rekomendasi Buku untuk Anggota
        // Ambil 4 buku terbaru yang stoknya masih ada
        $recommendedBooks = Book::where('stock', '>', 0)->latest()->take(4)->get();

        // Kirim semua variabel ke view dashboard
        return view('dashboard', compact(
            'myActiveLoansCount', // Variabel krusial agar tidak error lagi
            'totalBooks', 
            'totalUsers', 
            'totalLoans', 
            'latestLoans', 
            'recommendedBooks'
        ));
    }
}