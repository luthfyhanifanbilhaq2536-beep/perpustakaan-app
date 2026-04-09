@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Pinjaman Saya</h2>
        <p class="text-slate-500 mt-1 italic">Daftar buku yang sedang Anda petualangi.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-[10px] font-black uppercase tracking-widest">
                        <th class="p-6 pl-10">Buku</th>
                        <th class="p-6">Tanggal Pinjam</th>
                        <th class="p-6">Batas Kembali</th>
                        <th class="p-6 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($loans as $loan)
                    <tr class="hover:bg-blue-50/30 transition-colors">
                        <td class="p-6 pl-10">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-10 bg-slate-100 rounded-lg overflow-hidden flex-shrink-0 border border-slate-200">
                                    @if($loan->book->image)
                                        <img src="{{ asset('storage/books/'.$loan->book->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-[8px] font-bold text-slate-300">NO IMG</div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $loan->book->title }}</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ $loan->book->author }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-6 text-slate-600 font-medium">
                            {{ $loan->created_at->format('d M Y') }}
                        </td>
                        <td class="p-6 text-slate-600 font-medium italic">
                            {{ $loan->return_date ? $loan->return_date->format('d M Y') : 'Belum Kembali' }}
                        </td>
                        <td class="p-6 text-center">
                            @if($loan->status == 'borrowed')
                                <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase bg-amber-100 text-amber-600 border border-amber-200 shadow-sm shadow-amber-100">Sedang Dipinjam</span>
                            @else
                                <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-600 border border-emerald-200 shadow-sm shadow-emerald-100">Sudah Kembali</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="p-4 bg-slate-50 rounded-full mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <p class="text-slate-400 font-bold italic">Anda belum meminjam buku apapun.</p>
                                <a href="{{ route('books.index') }}" class="mt-4 text-blue-600 font-black text-xs uppercase tracking-widest hover:underline">Cari Buku Sekarang &rarr;</a>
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