<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal (Mass Assignment).
     * Ini akan memperbaiki error MassAssignmentException yang Anda alami.
     */
    protected $fillable = [
        'title', 
        'author', 
        'stock', 
        'image' // TAMBAHKAN INI
    ];
}