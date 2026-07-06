@extends('layouts.app')

@section('title', 'Detail Aspirasi')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Navigasi -->
    <div class="mb-8 flex justify-between items-center">
        <a href="{{ route('aspirasi.index') }}" class="text-sm font-bold text-blue-900 hover:text-blue-600 transition flex items-center gap-1">
            &larr; Kembali ke Daftar
        </a>
        
        <div class="flex gap-3">
            <a href="{{ route('aspirasi.edit', $aspirasi) }}" class="text-blue-950 bg-yellow-400 hover:bg-yellow-500 px-5 py-2 rounded-xl font-bold text-xs transition shadow-lg shadow-yellow-100">
                EDIT
            </a>
            <form action="{{ route('aspirasi.destroy', $aspirasi) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-5 py-2 rounded-xl font-bold text-xs transition">
                    HAPUS
                </button>
            </form>
        </div>
    </div>

    <!-- Card dengan Gradasi Halus -->
    <div class="bg-white rounded-3xl shadow-2xl shadow-blue-100 border border-blue-50 overflow-hidden">
        <!-- Header dengan Gradasi Navy -->
        <div class="bg-gradient-to-r from-blue-950 to-blue-800 p-8 text-white">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-yellow-400 block mb-2">Aspirasi #{{ $aspirasi->id }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight">{{ $aspirasi->judul }}</h1>
            <div class="flex items-center gap-3 mt-4 text-blue-200 text-sm">
                <span class="font-bold text-white">{{ $aspirasi->nama }}</span>
                <span>•</span>
                <span>{{ $aspirasi->email ?? 'Tanpa Email' }}</span>
            </div>
        </div>

        <div class="p-8 space-y-8">
            <!-- Status Badges -->
            <div>
                @php
                    $statusStyles = [
                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                        'diproses' => 'bg-blue-100 text-blue-800 border-blue-200',
                        'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    ];
                @endphp
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest border {{ $statusStyles[$aspirasi->status] }}">
                    {{ $aspirasi->status }}
                </span>
            </div>

            <!-- Konten -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold text-blue-950 uppercase tracking-widest">Detail Pesan</h3>
                <div class="text-blue-900 text-lg leading-relaxed bg-blue-50/50 p-6 rounded-2xl border border-blue-100">
                    {{ $aspirasi->isi }}
                </div>
            </div>

            <!-- Footer Meta -->
            <div class="flex justify-between items-center text-[10px] text-blue-400 border-t border-blue-50 pt-6 font-bold uppercase tracking-widest">
                <div>Dibuat: {{ $aspirasi->created_at->format('d M Y, H:i') }}</div>
                <div>Update: {{ $aspirasi->updated_at->format('d M Y, H:i') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection