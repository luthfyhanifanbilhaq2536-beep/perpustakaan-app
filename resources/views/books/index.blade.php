@extends('layouts.app')

@section('content')
<div class="flex justify-between mb-6 items-center">
    <h2 class="text-2xl font-bold text-gray-800">Daftar Koleksi Buku</h2>
    
    {{-- HANYA STAF yang bisa melihat tombol Tambah Buku --}}
    @if(Auth::user()->role == 'staf')
        <a href="{{ route('books.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg shadow transition font-semibold">
            + Tambah Buku Baru
        </a>
    @endif
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-gray-700 uppercase text-sm">
                <th class="p-4 text-left border-b">Judul</th>
                <th class="p-4 text-left border-b">Penulis</th>
                <th class="p-4 text-center border-b">Stok</th>
                <th class="p-4 text-center border-b">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-600">
            @foreach($books as $book)
            <tr class="hover:bg-gray-50 transition border-b">
                <td class="p-4">{{ $book->title }}</td>
                <td class="p-4">{{ $book->author }}</td>
                <td class="p-4 text-center font-bold">
                    <span class="{{ $book->stock <= 0 ? 'text-red-500' : 'text-green-600' }}">
                        {{ $book->stock }}
                    </span>
                </td>
                <td class="p-4 text-center flex justify-center gap-2">
                    
                    {{-- FITUR KHUSUS STAF (Edit & Hapus) --}}
                    @if(Auth::user()->role == 'staf')
                        <a href="{{ route('books.edit', $book->id) }}" class="bg-yellow-400 text-white px-3 py-1.5 rounded-lg hover:bg-yellow-500 shadow-sm transition text-sm">
                            Edit
                        </a>

                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1.5 rounded-lg hover:bg-red-600 shadow-sm transition text-sm">
                                Hapus
                            </button>
                        </form>
                    @endif

                    {{-- FITUR KHUSUS ANGGOTA (Pinjam) --}}
                    @if(Auth::user()->role == 'anggota')
                        @if($book->stock > 0)
                            <form action="{{ route('books.borrow') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg hover:bg-indigo-700 shadow-sm transition text-sm font-bold" 
                                        onclick="return confirm('Pinjam buku {{ $book->title }}?')">
                                    Pinjam
                                </button>
                            </form>
                        @else
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded font-bold uppercase">Stok Habis</span>
                        @endif
                    @endif

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection