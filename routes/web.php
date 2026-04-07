<?php

use Illuminate\Support\Facades\Route;
// Import Controller yang sudah kita buat
use App\Http\Controllers\BookController;

use App\Http\Controllers\AuthController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
// Guest Only (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Auth Only (Sudah Login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Tambahkan Middleware 'auth' ke route buku agar tidak bisa diakses orang asing
Route::resource('books', BookController::class)->middleware('auth');

// Mengarahkan halaman utama (/) langsung ke fungsi index di BookController
Route::get('/', [BookController::class, 'index']);

// Membuat semua route CRUD (index, create, store, edit, update, destroy) secara otomatis
Route::resource('books', BookController::class);

// Route tambahan untuk Peminjaman dan Pengembalian
Route::post('/books/borrow', [BookController::class, 'borrow'])->name('books.borrow');
Route::post('/books/return/{loanId}', [BookController::class, 'returnBook'])->name('books.return');

// Di web.php
Route::get('/loans', [App\Http\Controllers\BookController::class, 'loanIndex'])->name('loans.index')->middleware('auth');

// Route yang HANYA bisa diakses setelah Login
Route::middleware('auth')->group(function () {
    Route::get('/', [BookController::class, 'dashboard'])->name('dashboard');
    Route::get('/loans', [BookController::class, 'loanIndex'])->name('loans.index');
    Route::post('/books/borrow', [BookController::class, 'borrow'])->name('books.borrow');
    Route::post('/books/return/{loanId}', [BookController::class, 'returnBook'])->name('books.return');
});