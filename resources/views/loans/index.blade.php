@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Manajemen Peminjaman</h2>
            <p class="text-slate-500 mt-2 italic flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Pantau sirkulasi buku dan kelola pengembalian anggota.
            </p>
        </div>

        {{-- TOMBOL INPUT OFFLINE --}}
        <a href="{{ route('loans.offline.create') }}" class="inline-flex items-center gap-3 bg-slate-900 hover:bg-blue-600 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-slate-200 active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Pinjam Offline
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 border-b border-slate-100 bg-slate-50/30">
            <h3 class="font-black text-slate-800 flex items-center gap-3 text-xs uppercase tracking-[0.2em]">
                <div class="h-2 w-2 bg-blue-500 rounded-full animate-pulse"></div>
                Daftar Transaksi Aktif & Riwayat
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-[10px] font-black uppercase tracking-widest border-b border-slate-100">
                        <th class="p-6 pl-10">Peminjam</th>
                        <th class="p-6">Informasi Buku</th>
                        <th class="p-6">Waktu Pinjam</th>
                        <th class="p-6 text-center">Status</th>
                        <th class="p-6 text-right pr-10">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($loans as $loan)
                    <tr class="hover:bg-blue-50/20 transition-colors duration-300">
                        <td class="p-6 pl-10">
                            <div class="flex items-center gap-4">
                                <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-sm font-black text-white shadow-lg shadow-blue-100">
                                    {{ strtoupper(substr($loan->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800 leading-none">{{ $loan->user->name }}</p>
                                    <p class="text-[10px] text-slate-400 mt-1.5 font-bold uppercase tracking-wider">{{ $loan->user->role }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="p-6">
                            <p class="text-sm font-bold text-slate-700 line-clamp-1">{{ $loan->book->title }}</p>
                            <p class="text-[10px] text-slate-400 font-bold mt-1 uppercase">ID: #BOK-{{ $loan->book->id }}</p>
                        </td>

                        <td class="p-6">
                            <div class="space-y-1">
                                <p class="text-xs font-bold text-slate-600 flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    {{ $loan->loan_date->format('d M Y') }}
                                </p>
                                <p class="text-[10px] font-black text-rose-400 flex items-center gap-2 uppercase tracking-tighter">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                    Deadline: {{ $loan->due_date ? $loan->due_date->format('d M Y') : '-' }}
                                </p>
                            </div>
                        </td>

                        <td class="p-6 text-center">
                            @if($loan->status == 'borrowed')
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black uppercase bg-amber-100 text-amber-600 border border-amber-200 shadow-sm shadow-amber-50">
                                    Sedang Dipinjam
                                </span>
                            @else
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black uppercase bg-emerald-100 text-emerald-600 border border-emerald-200 shadow-sm shadow-emerald-50">
                                    Sudah Kembali
                                </span>
                            @endif
                        </td>

                        <td class="p-6 text-right pr-10">
                            @if($loan->status == 'borrowed')
                                <form action="{{ route('books.return', $loan->id) }}" method="POST" onsubmit="return confirm('Proses pengembalian buku?')">
                                    @csrf
                                    <button class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-emerald-100 transition active:scale-95">
                                        Check In
                                    </button>
                                </form>
                            @else
                                <div class="flex flex-col items-end">
                                    <span class="text-[10px] text-slate-300 font-black uppercase italic tracking-widest">Selesai</span>
                                    <p class="text-[9px] text-slate-400 font-bold mt-1">Kembali: {{ $loan->return_date ? $loan->return_date->format('d M Y') : '-' }}</p>
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-24 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="p-6 bg-slate-50 rounded-full border border-slate-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <p class="text-slate-400 font-black text-sm uppercase tracking-widest">Belum ada transaksi</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection