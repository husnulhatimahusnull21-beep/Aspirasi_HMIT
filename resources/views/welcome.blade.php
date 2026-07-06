<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Aspirasi | HMIT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800">

    <main class="max-w-5xl mx-auto py-12 px-6">
        
        <header class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Aspirasi Anggota</h1>
                <p class="text-slate-500 mt-2">Daftar suara yang masuk untuk HMIT yang lebih baik.</p>
            </div>
            <a href="{{ route('aspirasi.create') }}" 
               class="bg-slate-900 hover:bg-black text-white px-8 py-3 rounded-2xl font-semibold transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                + Kirim Baru
            </a>
        </header>

        @if(session('success'))
            <div class="mb-8 p-6 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center shadow-sm">
                <span class="text-2xl mr-3">🎉</span> {{ session('success') }}
            </div>
        @endif

        <div class="space-y-6">
            @forelse($aspirasis as $item)
                <div class="group bg-white p-8 rounded-3xl border border-slate-100 shadow-[0_10px_30px_-5px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_40px_-5px_rgba(0,0,0,0.1)] transition-all duration-300">
                    
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center font-bold text-lg">
                                {{ substr($item->nama_anggota, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900">{{ $item->nama_anggota }}</h3>
                                <p class="text-sm text-blue-600 font-medium bg-blue-50 px-2 py-0.5 rounded-md inline-block">NIM: {{ $item->nim }}</p>
                            </div>
                        </div>
                        <time class="text-sm text-slate-400 font-medium">
                            {{ \Carbon\Carbon::parse($item->created_at)->format('d M, Y') }}
                        </time>
                    </div>
                    
                    <p class="text-slate-600 text-lg leading-relaxed italic border-l-4 border-slate-100 pl-6 group-hover:border-blue-500 transition-colors">
                        "{{ $item->pesan }}"
                    </p>

                    <div class="mt-8 pt-6 border-t border-slate-100 flex gap-4">
                        <a href="{{ route('aspirasi.edit', $item->id) }}" 
                           class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition">
                           Edit Aspirasi
                        </a>
                        <form action="{{ route('aspirasi.destroy', $item->id) }}" method="GET" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aspirasi ini?')">
                            @csrf
                            <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-700 transition">
                                Hapus Aspirasi
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-24 bg-white rounded-3xl border-2 border-dashed border-slate-200">
                    <h3 class="text-xl font-bold text-slate-400">Belum ada aspirasi</h3>
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>