<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. GUEST ONLY (Halaman sebelum Login) ---
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// --- 2. AUTH ONLY (Harus Login Baru Bisa Akses) ---
    Route::middleware('auth')->group(function () {
    
    // Halaman Utama (Dashboard) - Mengarah ke DashboardController
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen User (Hanya Staf)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    // Manajemen Buku (CRUD)
    Route::resource('books', BookController::class);
    Route::get('/my-loans', [BookController::class, 'myLoans'])->name('loans.my');
    // Fitur Peminjaman & Pengembalian
    Route::get('/loans', [BookController::class, 'loanIndex'])->name('loans.index');
    Route::post('/books/borrow', [BookController::class, 'borrow'])->name('books.borrow');
    Route::post('/books/return/{loanId}', [BookController::class, 'returnBook'])->name('books.return');
    Route::get('/loans/offline', [BookController::class, 'offlineBorrowCreate'])->name('loans.offline.create');
    Route::post('/loans/offline', [BookController::class, 'offlineBorrowStore'])->name('loans.offline.store');
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});