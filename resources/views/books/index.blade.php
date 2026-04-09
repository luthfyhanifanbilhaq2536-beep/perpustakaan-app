@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header Katalog --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Katalog Buku</h1>
            <p class="text-slate-500 mt-1 italic">Temukan petualangan barumu di koleksi kami.</p>
        </div>
        @if(Auth::user()->role == 'staf')
            <a href="{{ route('books.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-blue-100 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Tambah Buku
            </a>
        @endif
    </div>

    {{-- Tabel Katalog --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                    <tr>
                        <th class="px-10 py-6">Informasi Buku</th>
                        <th class="px-6 py-6 text-center">Status Stok</th>
                        <th class="px-10 py-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($books as $book)
                    <tr class="hover:bg-blue-50/20 transition-colors duration-300">
                        {{-- Info Buku --}}
                        <td class="px-10 py-6">
                            <div class="flex items-center gap-6">
                                <div class="h-20 w-16 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex-shrink-0 shadow-sm">
                                    @if($book->image)
                                        <img src="{{ asset('storage/books/'.$book->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-[8px] font-black text-slate-300 uppercase">No Image</div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-black text-slate-800 text-lg leading-tight">{{ $book->title }}</p>
                                    <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mt-1 italic">By {{ $book->author }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Stok --}}
                        <td class="px-6 py-6 text-center">
                            <span class="px-4 py-2 rounded-full text-[10px] font-black uppercase {{ $book->stock > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                {{ $book->stock }} Unit Tersedia
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-10 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                {{-- Jika Login sebagai Anggota --}}
                                @if(Auth::user()->role == 'anggota')
                                    @if($book->stock > 0)
                                        <button onclick="openBorrowModal('{{ $book->id }}', '{{ $book->title }}')" 
                                            class="bg-blue-600 text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-100 hover:bg-blue-700 transition active:scale-95">
                                            Pinjam
                                        </button>
                                    @else
                                        <button disabled class="bg-slate-100 text-slate-400 px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest cursor-not-allowed">
                                            Habis
                                        </button>
                                    @endif

                                {{-- Jika Login sebagai Staf --}}
                                @elseif(Auth::user()->role == 'staf')
                                    <a href="{{ route('books.edit', $book->id) }}" class="p-3 bg-amber-50 text-amber-600 rounded-xl hover:bg-amber-600 hover:text-white transition shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-3 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL FORM PINJAM --}}
<div id="borrowModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-md rounded-[3rem] shadow-2xl p-10 animate-in fade-in zoom-in duration-300">
        <div class="mb-8 text-center">
            <div class="h-16 w-16 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h3 class="text-2xl font-black text-slate-800 tracking-tight leading-tight">Lengkapi Peminjaman</h3>
            <p class="text-blue-600 text-[10px] font-black uppercase tracking-widest mt-2 px-4 py-1 bg-blue-50 inline-block rounded-full" id="modalBookTitle"></p>
        </div>

        <form action="{{ route('books.borrow') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="book_id" id="modalBookId">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Mulai Pinjam</label>
                    <input type="date" name="loan_date" value="{{ date('Y-m-d') }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl font-bold text-sm outline-none focus:border-blue-500 focus:bg-white transition-all shadow-inner" required>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Harus Kembali</label>
                    <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+7 days')) }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl font-bold text-sm text-blue-600 outline-none focus:border-blue-500 focus:bg-white transition-all shadow-inner" required>
                    <p class="text-[9px] text-slate-400 mt-2 italic font-medium">* Default peminjaman adalah 7 hari.</p>
                </div>
            </div>

            <div class="flex flex-col gap-3 pt-4">
                <button type="submit" class="w-full bg-slate-900 text-white px-6 py-5 rounded-[1.5rem] font-black text-xs uppercase tracking-[0.2em] shadow-xl hover:bg-blue-600 transition-all active:scale-95">
                    Konfirmasi Pinjam
                </button>
                <button type="button" onclick="closeBorrowModal()" class="w-full py-2 text-[10px] font-black uppercase text-slate-400 tracking-widest hover:text-slate-600 transition">
                    Batalkan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- SCRIPT MODAL --}}
<script>
    function openBorrowModal(id, title) {
        const modal = document.getElementById('borrowModal');
        document.getElementById('modalBookId').value = id;
        document.getElementById('modalBookTitle').innerText = title;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeBorrowModal() {
        const modal = document.getElementById('borrowModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Menutup modal jika klik di luar box putih
    window.onclick = function(event) {
        const modal = document.getElementById('borrowModal');
        if (event.target == modal) {
            closeBorrowModal();
        }
    }
</script>
@endsection