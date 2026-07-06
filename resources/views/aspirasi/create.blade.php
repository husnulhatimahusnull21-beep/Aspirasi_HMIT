@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-6">
    {{-- Header --}}
    <div class="mb-10 text-center md:text-left">
        <h1 class="text-4xl font-extrabold text-blue-950 tracking-tight">Kirim Aspirasi</h1>
        <p class="text-blue-600 mt-2 text-lg font-medium">Sampaikan aspirasi Anda untuk kemajuan HMIT.</p>
    </div>

    {{-- Form --}}
    <form action="{{ route('aspirasi.store') }}" method="POST" class="bg-white p-8 md:p-12 rounded-3xl border border-blue-100 shadow-[0_20px_50px_rgba(23,37,84,0.07)]">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div class="space-y-2">
                <label class="text-xs font-bold text-blue-900 uppercase tracking-widest ml-1">Nama Lengkap</label>
                <input type="text" name="nama" class="w-full px-4 py-3 bg-blue-50/50 border border-blue-100 rounded-xl focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 outline-none transition-all" placeholder="Masukkan nama Anda">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold text-blue-900 uppercase tracking-widest ml-1">Email (Opsional)</label>
                <input type="email" name="email" class="w-full px-4 py-3 bg-blue-50/50 border border-blue-100 rounded-xl focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 outline-none transition-all" placeholder="contoh@email.com">
            </div>
        </div>

        <div class="space-y-2 mb-8">
            <label class="text-xs font-bold text-blue-900 uppercase tracking-widest ml-1">Judul Aspirasi</label>
            <input type="text" name="judul" class="w-full px-4 py-3 bg-blue-50/50 border border-blue-100 rounded-xl focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 outline-none transition-all" placeholder="Apa yang ingin disampaikan?">
        </div>

        <div class="space-y-2 mb-10">
            <label class="text-xs font-bold text-blue-900 uppercase tracking-widest ml-1">Isi Aspirasi</label>
            <textarea name="isi" rows="5" class="w-full px-4 py-3 bg-blue-50/50 border border-blue-100 rounded-xl focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20 outline-none transition-all" placeholder="Tulis aspirasi Anda secara mendetail..."></textarea>
        </div>

        <button type="submit" class="w-full bg-blue-950 hover:bg-blue-900 text-yellow-400 font-bold py-4 rounded-xl transition-all active:scale-[0.98] shadow-lg shadow-blue-900/20 border-2 border-yellow-500 hover:border-yellow-400">
            Kirim Aspirasi Sekarang
        </button>
    </form>
</div>
@endsection