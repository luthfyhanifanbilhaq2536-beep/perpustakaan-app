@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('books.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Buku
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="bg-blue-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">Tambah Koleksi Buku Baru</h2>
        </div>

        <form action="{{ route('books.store') }}" method="POST" class="p-8">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Judul Buku</label>
                    <input type="text" name="title" id="title" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" 
                        placeholder="Masukkan judul buku..." required>
                </div>

                <div>
                    <label for="author" class="block text-sm font-semibold text-gray-700 mb-2">Nama Penulis</label>
                    <input type="text" name="author" id="author" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" 
                        placeholder="Nama penulis buku..." required>
                </div>

                <div class="w-1/3">
                    <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Stok</label>
                    <input type="number" name="stock" id="stock" min="1"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" 
                        value="1" required>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end gap-4">
                <button type="reset" class="px-6 py-2.5 rounded-lg text-gray-600 hover:bg-gray-100 transition font-medium">
                    Reset
                </button>
                <button type="submit" class="px-8 py-2.5 bg-green-500 hover:bg-green-600 text-white rounded-lg shadow-md hover:shadow-lg transition font-bold">
                    Simpan Koleksi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection