<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Aspirasi | HMIT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-100 via-slate-50 to-slate-50">

    <div class="max-w-md w-full glass p-8 rounded-3xl shadow-[0_20px_50px_rgba(8,_112,_184,_0.1)]">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Kirim Aspirasi</h1>
            <p class="text-slate-500 mt-2 text-sm">Bagikan ide brilian Anda untuk kemajuan kita.</p>
        </div>

        <form action="{{ route('aspirasi.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-widest ml-1">Nama Lengkap</label>
                <input type="text" name="nama_anggota" placeholder="Contoh: Budi Santoso" required 
                    class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 bg-white/50 focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-300">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-widest ml-1">NIM</label>
                <input type="text" name="nim" placeholder="202610xxxx" required 
                    class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 bg-white/50 focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-300">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-500 uppercase tracking-widest ml-1">Pesan Aspirasi</label>
                <textarea name="pesan" rows="4" placeholder="Tuliskan aspirasi Anda..." required 
                    class="w-full px-5 py-3.5 rounded-2xl border border-slate-200 bg-white/50 focus:border-blue-400 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-300 resize-none"></textarea>
            </div>

            <button type="submit" 
                class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-4 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform active:scale-95">
                Kirim Aspirasi
            </button>

            <a href="{{ route('aspirasi.index') }}" 
               class="block text-center text-sm font-medium text-slate-400 hover:text-slate-600 transition">
               Kembali ke Daftar
            </a>
        </form>
    </div>

</body>
</html>