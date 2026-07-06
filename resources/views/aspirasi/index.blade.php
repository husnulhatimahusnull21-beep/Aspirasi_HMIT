@extends('layouts.app')

@section('title', 'Daftar Aspirasi')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <!-- Judul dengan warna Navy -->
        <h1 class="text-4xl font-extrabold text-blue-950 tracking-tight">Daftar Aspirasi</h1>
        <p class="text-blue-800 mt-1">Daftar masukan dan suara mahasiswa untuk perbaikan HMIT.</p>
    </div>
    <!-- Tombol dengan warna Kuning Emas -->
    <a href="{{ route('aspirasi.create') }}" class="bg-yellow-400 hover:bg-yellow-500 text-blue-950 px-6 py-3 rounded-xl font-bold shadow-lg shadow-yellow-200 transition-all transform hover:-translate-y-0.5 active:scale-95">
        + Buat Baru
    </a>
</div>

<!-- Card dengan border halus dan shadow -->
<div class="bg-white rounded-3xl shadow-xl shadow-blue-50 border border-blue-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <!-- Header Tabel Navy -->
                <tr class="bg-blue-950 text-white">
                    <th class="p-6 text-xs font-bold uppercase tracking-widest">Judul & Pengirim</th>
                    <th class="p-6 text-xs font-bold uppercase tracking-widest">Isi Singkat</th>
                    <th class="p-6 text-xs font-bold uppercase tracking-widest">Status</th>
                    <th class="p-6 text-xs font-bold uppercase tracking-widest">Tanggal</th>
                    <th class="p-6 text-xs font-bold uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-blue-50">
                @forelse($aspirasis as $aspirasi)
                    <tr class="hover:bg-blue-50/50 transition-colors">
                        <td class="p-6">
                            <div class="font-bold text-blue-950 mb-0.5">{{ $aspirasi->judul }}</div>
                            <div class="text-xs text-blue-600 font-medium">{{ $aspirasi->nama }}</div>
                        </td>
                        <td class="p-6 text-blue-800 text-sm max-w-xs truncate">
                            {{ $aspirasi->isi }}
                        </td>
                        <td class="p-6">
                            @php
                                $statusStyles = [
                                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'diproses' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusStyles[$aspirasi->status] ?? 'bg-gray-100' }}">
                                {{ strtoupper($aspirasi->status) }}
                            </span>
                        </td>
                        <td class="p-6 text-sm text-blue-600 font-medium">
                            {{ $aspirasi->created_at->format('d M Y') }}
                        </td>
                        <td class="p-6 text-right">
                             <a href="{{ route('aspirasi.show', $aspirasi) }}" class="text-blue-950 font-bold hover:text-yellow-600 transition">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-20 text-center text-blue-400">
                            <p class="font-semibold">Belum ada aspirasi yang masuk.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection