<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * Menampilkan daftar buku.
     */
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    /**
     * Menampilkan form tambah buku.
     */
    public function create()
    {
        // Cek apakah dia staf
        if (Auth::user()->role !== 'staf') {
            return redirect('/')->with('error', 'Hanya Staf yang boleh menambah buku!');
        }
        
        return view('books.create');
    }

    /**
     * Menyimpan buku baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit buku.
     */
   public function edit($id)
    {
        $book = \App\Models\Book::findOrFail($id);
        return view('books.edit', compact('book'));
    }

    /**
     * Memperbarui data buku.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        $book = Book::findOrFail($id);
        $book->update($request->all());

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Menghapus buku.
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Fitur Peminjaman Buku.
     */
    public function borrow(Request $request)
    {
        $book = Book::findOrFail($request->book_id);

        // Validasi: Pastikan stok tersedia
        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku sedang kosong.');
        }

        // 1. Simpan data ke tabel loans
        Loan::create([
            'user_id' => Auth::id(), // Mengambil ID user yang sedang login
            'book_id' => $book->id,
            'loan_date' => now(),
            'status' => 'borrowed'
        ]);

        // 2. Kurangi stok buku
        $book->decrement('stock');

        return back()->with('success', 'Buku berhasil dipinjam!');
    }

    /**
     * Fitur Pengembalian Buku.
     */
    public function returnBook($loanId)
    {
        $loan = Loan::findOrFail($loanId);

        // Pastikan tidak mengembalikan buku yang sudah berstatus 'returned'
        if ($loan->status === 'returned') {
            return back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        $loan->update([
            'status' => 'returned',
            'return_date' => now()
        ]);

        // Kembalikan stok buku
        Book::find($loan->book_id)->increment('stock');

        return back()->with('success', 'Buku telah dikembalikan!');
    }

    public function loanIndex() {
        $loans = \App\Models\Loan::with(['user', 'book'])->get();
        return view('loans.index', compact('loans'));
    }

    public function dashboard()
    {
        $totalBuku = \App\Models\Book::sum('stock');
        $totalAnggota = \App\Models\User::count();
        $bukuDipinjam = \App\Models\Loan::where('status', 'borrowed')->count();
        
        // Ambil 5 transaksi peminjaman terbaru untuk ditampilkan di tabel kecil
        $recentLoans = \App\Models\Loan::with(['user', 'book'])->latest()->take(5)->get();

        return view('dashboard', compact('totalBuku', 'totalAnggota', 'bukuDipinjam', 'recentLoans'));
    }
}