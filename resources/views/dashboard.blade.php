@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">

    {{-- 1. TAMPILAN KHUSUS STAF --}}
    @if(Auth::user()->role == 'staf')
        <div class="mb-10">
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Ringkasan Sistem</h2>
            <p class="text-slate-500 mt-2 flex items-center gap-2">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                </span>
                Pantau aktivitas perpustakaan secara real-time.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            {{-- Katalog --}}
            <div class="bg-white p-1 rounded-3xl shadow-sm border border-slate-200 group hover:border-blue-400 transition-all duration-300">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-blue-50 rounded-2xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Katalog</span>
                    </div>
                    <p class="text-slate-500 font-bold text-xs uppercase tracking-wider">Total Stok Buku</p>
                    <h3 class="text-4xl font-black text-slate-800 mt-1">{{ number_format($totalBooks) }}</h3>
                </div>
            </div>

            {{-- Users --}}
            <div class="bg-white p-1 rounded-3xl shadow-sm border border-slate-200 group hover:border-emerald-400 transition-all duration-300">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-emerald-50 rounded-2xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Users</span>
                    </div>
                    <p class="text-slate-500 font-bold text-xs uppercase tracking-wider">Anggota Aktif</p>
                    <h3 class="text-4xl font-black text-slate-800 mt-1">{{ number_format($totalUsers) }}</h3>
                </div>
            </div>

            {{-- Live --}}
            <div class="bg-white p-1 rounded-3xl shadow-sm border border-slate-200 group hover:border-amber-400 transition-all duration-300">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-amber-50 rounded-2xl text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Live</span>
                    </div>
                    <p class="text-slate-500 font-bold text-xs uppercase tracking-wider">Sedang Dipinjam</p>
                    <h3 class="text-4xl font-black text-slate-800 mt-1">{{ number_format($totalLoans) }}</h3>
                </div>
            </div>
        </div>

        {{-- Tabel Peminjaman --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-bold text-slate-800 flex items-center gap-2 text-sm uppercase tracking-widest">Peminjaman Terakhir</h3>
                <a href="{{ route('loans.index') }}" class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-slate-400 text-[10px] font-black uppercase tracking-widest">
                            <th class="p-5 pl-8">Peminjam</th>
                            <th class="p-5">Buku</th>
                            <th class="p-5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($latestLoans as $loan)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-5 pl-8">
                                <div class="flex items-center gap-3 italic font-bold text-slate-700">
                                    {{ $loan->user->name }}
                                </div>
                            </td>
                            <td class="p-5">
                                <p class="text-sm font-bold text-slate-800">{{ $loan->book->title }}</p>
                            </td>
                            <td class="p-5 text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $loan->status == 'borrowed' ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600' }}">
                                    {{ $loan->status == 'borrowed' ? 'Dipinjam' : 'Kembali' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="p-10 text-center text-slate-400 italic">Belum ada aktivitas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- 2. TAMPILAN KHUSUS ANGGOTA --}}
    @else
        <div class="relative bg-blue-600 rounded-[2.5rem] p-8 md:p-14 overflow-hidden mb-12 shadow-2xl shadow-blue-200">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div>
                    <span class="inline-block px-4 py-1.5 rounded-full bg-blue-500/30 text-blue-100 text-[10px] font-black uppercase tracking-[0.2em] mb-6">Library Member</span>
                    <h1 class="text-4xl md:text-5xl font-black text-white leading-tight">Halo, {{ Auth::user()->name }}!</h1>
                    <p class="text-blue-100 mt-4 text-lg leading-relaxed">Siap membaca petualangan baru hari ini?</p>
                    <div class="mt-8 flex gap-4">
                        <a href="{{ route('books.index') }}" class="bg-white text-blue-600 px-8 py-4 rounded-2xl font-black text-sm shadow-xl hover:bg-blue-50 transition active:scale-95">Cari Buku</a>
                        <a href="{{ route('loans.my') }}" class="bg-blue-500 text-white px-8 py-4 rounded-2xl font-black text-sm border border-blue-400 hover:bg-blue-400 transition active:scale-95">Pinjaman Saya</a>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-md border border-white/20 p-8 rounded-[2rem] w-full md:w-80 shrink-0 shadow-inner">
                    <div class="flex justify-between items-end mb-4">
                        <div>
                            <p class="text-blue-200 text-[10px] font-black uppercase tracking-widest">Buku Dipinjam</p>
                            <h4 class="text-white text-3xl font-black">{{ $myActiveLoansCount }} <span class="text-blue-300 text-sm font-bold">/ 3</span></h4>
                        </div>
                        <div class="text-right">
                            <span class="text-white text-xs font-black">{{ round(($myActiveLoansCount / 3) * 100) }}%</span>
                        </div>
                    </div>
                    
                    <div class="w-full bg-blue-900/30 h-3 rounded-full overflow-hidden mb-4 border border-white/5">
                        <div class="bg-white h-full transition-all duration-700 ease-out" style="width: {{ ($myActiveLoansCount / 3) * 100 }}%"></div>
                    </div>

                    <p class="text-blue-100 text-[10px] italic font-medium">
                        @if($myActiveLoansCount >= 3)
                            <span class="text-amber-300 font-bold">! Kuota penuh</span>, kembalikan buku untuk meminjam lagi.
                        @else
                            Sisa kuota: <strong>{{ 3 - $myActiveLoansCount }} buku</strong> lagi.
                        @endif
                    </p>
                </div>
            </div>
            
            <svg class="absolute right-[-20px] bottom-[-20px] h-80 w-80 text-blue-500/20 transform -rotate-12 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
        </div>

        <div class="flex items-center justify-between mb-8 px-2">
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Rekomendasi Buku</h2>
                <div class="h-1.5 w-10 bg-blue-600 rounded-full mt-2"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($recommendedBooks as $book)
                <div class="group bg-white p-5 rounded-[2.5rem] border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div class="aspect-[3/4] bg-slate-50 rounded-[1.8rem] mb-4 overflow-hidden relative border border-slate-100">
                        @if($book->image)
                            <img src="{{ asset('storage/books/'.$book->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-200 font-black text-xs">NO COVER</div>
                        @endif
                    </div>
                    <h3 class="font-black text-slate-800 line-clamp-1 group-hover:text-blue-600 transition-colors">{{ $book->title }}</h3>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">{{ $book->author }}</p>
                </div>
            @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-slate-400 italic font-bold">Belum ada rekomendasi buku tersedia.</p>
                </div>
            @endforelse
        </div>
    @endif

</div>
@endsection