@extends('layouts.app')

@section('title', 'Edit Aspirasi')

@section('content')
<div class="max-w-2xl mx-auto py-10">
    <div class="mb-8">
        <a href="{{ route('aspirasi.index') }}" class="text-sm font-bold text-blue-900 hover:text-yellow-600 transition-all inline-flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Daftar</span>
        </a>
        <h1 class="text-4xl font-extrabold text-blue-950 tracking-tight mt-4">Edit & Update Status</h1>
        <p class="text-blue-600/70 mt-2 text-lg">Perbarui detail aspirasi atau kelola status progresnya.</p>
    </div>

    <form action="{{ route('aspirasi.update', $aspirasi) }}" method="POST" 
          class="bg-white p-10 rounded-[2rem] shadow-2xl shadow-blue-100 border border-blue-50 space-y-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
                <label for="nama" class="text-[11px] font-black text-blue-400 uppercase tracking-[0.2em] ml-1">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $aspirasi->nama) }}" required 
                    class="w-full px-6 py-4 rounded-2xl border border-blue-100 bg-blue-50/30 focus:bg-white focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 outline-none transition-all duration-300">
            </div>

            <div class="space-y-3">
                <label for="email" class="text-[11px] font-black text-blue-400 uppercase tracking-[0.2em] ml-1">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $aspirasi->email) }}"
                    class="w-full px-6 py-4 rounded-2xl border border-blue-100 bg-blue-50/30 focus:bg-white focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 outline-none transition-all duration-300">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
                <label for="judul" class="text-[11px] font-black text-blue-400 uppercase tracking-[0.2em] ml-1">Judul Aspirasi</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $aspirasi->judul) }}" required 
                    class="w-full px-6 py-4 rounded-2xl border border-blue-100 bg-blue-50/30 focus:bg-white focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 outline-none transition-all duration-300">
            </div>

            <div class="space-y-3">
                <label for="status" class="text-[11px] font-black text-blue-400 uppercase tracking-[0.2em] ml-1">Status Progres</label>
                <select id="status" name="status" required 
                    class="w-full px-6 py-4 rounded-2xl border border-blue-100 bg-blue-50/30 focus:bg-white focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 outline-none transition-all duration-300 appearance-none">
                    <option value="pending" {{ old('status', $aspirasi->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ old('status', $aspirasi->status) === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ old('status', $aspirasi->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </div>

        <div class="space-y-3">
            <label for="isi" class="text-[11px] font-black text-blue-400 uppercase tracking-[0.2em] ml-1">Isi Aspirasi</label>
            <textarea id="isi" name="isi" rows="6" required 
                class="w-full px-6 py-4 rounded-2xl border border-blue-100 bg-blue-50/30 focus:bg-white focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 outline-none transition-all duration-300 resize-none">{{ old('isi', $aspirasi->isi) }}</textarea>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" 
                class="flex-1 bg-gradient-to-r from-blue-950 to-blue-800 hover:from-yellow-600 hover:to-yellow-500 text-white font-black uppercase tracking-widest py-5 rounded-2xl shadow-xl shadow-blue-200 transition-all duration-300 transform active:scale-[0.98]">
                Perbarui
            </button>
            <a href="{{ route('aspirasi.index') }}" 
               class="px-8 py-5 border border-blue-100 text-blue-900 font-bold rounded-2xl hover:bg-blue-50 transition-all">
               Batal
            </a>
        </div>
    </form>
</div>
@endsection