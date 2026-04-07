@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-6">Daftar Peminjaman Aktif</h2>

<table class="w-full border-collapse bg-white shadow-sm">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-3 border text-left">Nama Anggota</th>
            <th class="p-3 border text-left">Judul Buku</th>
            <th class="p-3 border text-left">Tgl Pinjam</th>
            <th class="p-3 border text-left">Status</th>
            <th class="p-3 border text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($loans as $loan)
        <tr>
            <td class="p-3 border">{{ $loan->user->name }}</td>
            <td class="p-3 border">{{ $loan->book->title }}</td>
            <td class="p-3 border">{{ $loan->loan_date }}</td>
            <td class="p-3 border">
                <span class="px-2 py-1 rounded text-xs {{ $loan->status == 'borrowed' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                    {{ ucfirst($loan->status) }}
                </span>
            </td>
            <td class="p-3 border text-center">
                @if($loan->status == 'borrowed')
                <form action="{{ route('books.return', $loan->id) }}" method="POST">
                    @csrf
                    <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-sm">Kembalikan</button>
                </form>
                @else
                -
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection