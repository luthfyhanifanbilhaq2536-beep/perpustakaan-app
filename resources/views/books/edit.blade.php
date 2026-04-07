@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Data Buku</h2>

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT') <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Judul Buku</label>
            <input type="text" name="title" value="{{ $book->title }}" class="w-full border rounded px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Penulis</label>
            <input type="text" name="author" value="{{ $book->author }}" class="w-full border rounded px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Stok</label>
            <input type="number" name="stock" value="{{ $book->stock }}" class="w-full border rounded px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('books.index') }}" class="text-gray-500 py-2">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Perbarui Data</button>
        </div>
    </form>
</div>
@endsection