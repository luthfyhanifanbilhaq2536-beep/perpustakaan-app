@extends('layouts.app')

@section('content')
<div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    
    <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl shadow-slate-900/20 overflow-hidden flex flex-col max-h-[90vh] animate-in fade-in zoom-in duration-300">
        
        <div class="p-8 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Tambah Koleksi Baru</h2>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mt-1">Sistem Manajemen Buku</p>
            </div>
            <a href="{{ route('books.index') }}" class="h-10 w-10 flex items-center justify-center rounded-2xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-100 transition-all shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        </div>

        <div class="p-8 overflow-x-auto overflow-y-auto whitespace-nowrap md:whitespace-normal custom-scrollbar">
            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="inline-block min-w-full md:block space-y-8">
                @csrf
                
                <div class="flex gap-8 md:block md:space-y-6">
                    <div class="min-w-[300px] md:min-w-full group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-blue-600 transition-colors">Judul Koleksi</label>
                        <input type="text" name="title" 
                            class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all font-bold text-slate-700 placeholder:text-slate-300" 
                            placeholder="Contoh: Atomic Habits" required>
                    </div>

                    <div class="min-w-[300px] md:min-w-full group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-blue-600 transition-colors">Nama Penulis</label>
                        <input type="text" name="author" 
                            class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all font-bold text-slate-700 placeholder:text-slate-300" 
                            placeholder="Contoh: James Clear" required>
                    </div>

                    <div class="flex gap-6 min-w-[500px] md:min-w-full md:grid md:grid-cols-2">
                        <div class="w-1/2 md:w-full group">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Jumlah Unit</label>
                            <input type="number" name="stock" min="1" value="1"
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all font-black text-blue-600" required>
                        </div>
                        <div class="w-1/2 md:w-full group text-wrap md:text-normal">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 italic">Informasi</label>
                            <p class="text-[11px] text-slate-400 leading-relaxed font-medium">
                                * Buku yang ditambahkan akan langsung tampil di katalog anggota.
                            </p>
                        </div>
                    </div>

                    <div class="min-w-[300px] md:min-w-full group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Cover Image (Optional)</label>
                        <div class="relative group">
                            <input type="file" name="image" 
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer hover:border-blue-400 hover:bg-blue-50/50 transition-all text-sm font-bold text-slate-500 file:hidden">
                            <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-10 flex items-center justify-end gap-4 sticky bottom-0 bg-white">
                    <button type="reset" class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-rose-500 transition-colors">Clear</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-blue-200 transition-all active:scale-95 flex items-center gap-2">
                        Simpan Koleksi
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Styling scrollbar agar lebih cantik */
    .custom-scrollbar::-webkit-scrollbar {
        height: 6px;
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }
</style>
@endsection