<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua data user, urutkan dari yang terbaru daftar
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }
}