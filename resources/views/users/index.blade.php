@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen User</h1>
        <p class="text-slate-500 mt-2 italic">Daftar seluruh staf dan anggota yang terdaftar di sistem.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-widest border-b border-slate-200">
                    <th class="p-6 pl-8">Informasi Pengguna</th>
                    <th class="p-6">Role / Jabatan</th>
                    <th class="p-6 text-center">Tanggal Bergabung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="p-6 pl-8">
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-sm font-black text-slate-500">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-6">
                        @if($user->role == 'staf')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase bg-blue-50 text-blue-600 border border-blue-100 tracking-wider">
                                Staf Perpus
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-600 border border-slate-200 tracking-wider">
                                Anggota
                            </span>
                        @endif
                    </td>
                    <td class="p-6 text-center text-sm font-medium text-slate-500">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection