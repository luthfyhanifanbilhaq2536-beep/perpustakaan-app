<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User; // Tambahkan ini agar tidak error saat memproses Offline Borrow
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * Menampilkan daftar buku untuk katalog.
     */
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    /**
     * Menampilkan form tambah buku (Hanya Staf).
     */
    public function create()
    {
        if (Auth::user()->role !== 'staf') {
            return redirect('/')->with('error', 'Akses ditolak!');
        }
        return view('books.create');
    }

    /**
     * Simpan buku baru dengan upload gambar.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/books'), $imageName);
            $data['image'] = $imageName;
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('books.edit', compact('book'));
    }

    /**
     * Update data buku.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $book = Book::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($book->image && file_exists(public_path('storage/books/' . $book->image))) {
                unlink(public_path('storage/books/' . $book->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/books'), $imageName);
            $data['image'] = $imageName;
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Data buku diperbarui!');
    }

    /**
     * Hapus buku.
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        if ($book->image && file_exists(public_path('storage/books/' . $book->image))) {
            unlink(public_path('storage/books/' . $book->image));
        }
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku telah dihapus!');
    }

    /**
     * PROSES PINJAM BUKU (Online - Untuk Anggota)
     */
    public function borrow(Request $request)
    {
        $request->validate([
            'book_id'   => 'required|exists:books,id',
            'loan_date' => 'required|date',
            'due_date'  => 'required|date|after_or_equal:loan_date',
        ]);

        $user = Auth::user();
        $book = Book::findOrFail($request->book_id);

        $currentLoansCount = Loan::where('user_id', $user->id)->where('status', 'borrowed')->count();
        if ($currentLoansCount >= 3) {
            return back()->with('error', 'Gagal! Anda sudah mencapai batas maksimal peminjaman (3 buku).');
        }

        $isAlreadyBorrowing = Loan::where('user_id', $user->id)
                                    ->where('book_id', $request->book_id)
                                    ->where('status', 'borrowed')
                                    ->exists();
        if ($isAlreadyBorrowing) {
            return back()->with('error', 'Gagal! Anda sedang meminjam buku ini.');
        }

        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku ini sedang kosong.');
        }

        Loan::create([
            'user_id'   => $user->id,
            'book_id'   => $book->id,
            'loan_date' => $request->loan_date,
            'due_date'  => $request->due_date,
            'status'    => 'borrowed'
        ]);

        $book->decrement('stock');

        return redirect()->route('loans.my')->with('success', 'Buku berhasil dipinjam!');
    }

    /**
     * PROSES KEMBALI BUKU
     */
    public function returnBook($loanId)
    {
        $loan = Loan::findOrFail($loanId);
        if ($loan->status === 'returned') {
            return back()->with('error', 'Sudah dikembalikan!');
        }

        $loan->update([
            'status' => 'returned',
            'return_date' => now()
        ]);

        Book::find($loan->book_id)->increment('stock');
        return back()->with('success', 'Buku telah dikembalikan!');
    }

    public function loanIndex() 
    {
        $loans = Loan::with(['user', 'book'])->latest()->get();
        return view('loans.index', compact('loans'));
    }

    public function myLoans()
    {
        $loans = Loan::with('book')->where('user_id', Auth::id())->latest()->get();
        return view('loans.my_loans', compact('loans'));
    }

    /**
     * FORM PINJAM OFFLINE (Untuk Staf)
     */
    public function offlineBorrowCreate()
    {
        if (Auth::user()->role !== 'staf') {
            return redirect('/')->with('error', 'Akses ditolak!');
        }

        $books = Book::where('stock', '>', 0)->get();
        return view('loans.offline_create', compact('books'));
    }

    /**
     * PROSES PINJAM OFFLINE (Registrasi Instan + Peminjaman)
     */
    public function offlineBorrowStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after:today',
        ]);

        // Cari user atau buat baru (Auto-Register)
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt('perpustakaan123'),
                'role' => 'anggota',
            ]);
        }

        // Validasi Kuota
        $activeLoans = Loan::where('user_id', $user->id)->where('status', 'borrowed')->count();
        if ($activeLoans >= 3) {
            return back()->with('error', 'Gagal! Anggota ini sudah mencapai batas 3 buku.');
        }
        
        // Validasi Duplikat (Agar Staf tidak input buku yang sama 2x untuk orang yang sama)
        $isAlreadyBorrowing = Loan::where('user_id', $user->id)
                                    ->where('book_id', $request->book_id)
                                    ->where('status', 'borrowed')
                                    ->exists();
        if ($isAlreadyBorrowing) {
            return back()->with('error', 'Gagal! Anggota ini sedang meminjam buku tersebut.');
        }

        Loan::create([
            'user_id' => $user->id,
            'book_id' => $request->book_id,
            'loan_date' => now(),
            'due_date' => $request->due_date,
            'status' => 'borrowed'
        ]);

        Book::find($request->book_id)->decrement('stock');

        return redirect()->route('loans.index')->with('success', 'Berhasil! Akun dibuat (jika baru) & peminjaman dicatat.');
    }
}