<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aspirasi | HMIT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full glass p-8 rounded-3xl shadow-[0_20px_50px_rgba(8,_112,_184,_0.1)]">
        <h1 class="text-2xl font-bold text-slate-900 mb-6 text-center">Edit Aspirasi</h1>

        <form action="{{ route('aspirasi.update', $aspirasi->id) }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="text-xs font-semibold text-slate-500 uppercase ml-1">Nama Lengkap</label>
                <input type="text" name="nama_anggota" value="{{ $aspirasi->nama_anggota }}" required 
                    class="w-full px-5 py-3.5 mt-1 rounded-2xl border border-slate-200 bg-white/50 focus:border-blue-400 outline-none transition-all">
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-500 uppercase ml-1">NIM</label>
                <input type="text" name="nim" value="{{ $aspirasi->nim }}" required 
                    class="w-full px-5 py-3.5 mt-1 rounded-2xl border border-slate-200 bg-white/50 focus:border-blue-400 outline-none transition-all">
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-500 uppercase ml-1">Pesan Aspirasi</label>
                <textarea name="pesan" rows="4" required 
                    class="w-full px-5 py-3.5 mt-1 rounded-2xl border border-slate-200 bg-white/50 focus:border-blue-400 outline-none transition-all">{{ $aspirasi->pesan }}</textarea>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-2xl transition-all">
                Simpan Perubahan
            </button>
            <a href="{{ route('aspirasi.index') }}" class="block text-center text-sm text-slate-400 hover:text-slate-600">Batal</a>
        </form>
    </div>
</body>
</html>