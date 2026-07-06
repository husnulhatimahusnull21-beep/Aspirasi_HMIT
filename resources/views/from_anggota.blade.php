<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aspirasi HMIT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-gray-800/40 backdrop-blur-md p-8 rounded-2xl border border-gray-700/60 shadow-2xl">
        
        <h2 class="text-2xl font-extrabold text-center mb-1 text-cyan-400 tracking-wide">KIRIM ASPIRASI</h2>
        <p class="text-center text-[10px] font-bold text-gray-400 mb-6 uppercase tracking-widest bg-gray-900/50 py-1 rounded-md">
            Teknik: <span class="text-amber-400">{{ Request::is('raw-aspirasi*') ? 'Raw SQL' : 'Query Builder' }}</span>
        </p>

        @php
            // Arahkan ke route store yang sesuai secara otomatis
            $submitUrl = Request::is('raw-aspirasi*') ? route('raw.store') : route('qb.store');
        @endphp

        <form action="{{ $submitUrl }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Nama Anggota</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required
                    class="w-full px-4 py-2 bg-gray-900/60 border border-gray-600 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-white placeholder-gray-500 transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">NIM</label>
                <input type="text" name="nim" placeholder="Masukkan NIM" required
                    class="w-full px-4 py-2 bg-gray-900/60 border border-gray-600 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-white placeholder-gray-500 transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Pesan Aspirasi</label>
                <textarea name="pesan" rows="4" placeholder="Tulis aspirasimu di sini..." required
                    class="w-full px-4 py-2 bg-gray-900/60 border border-gray-600 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-white placeholder-gray-500 transition"></textarea>
            </div>

            <div class="flex space-x-3 pt-2">
                <a href="{{ Request::is('raw-aspirasi*') ? route('raw.index') : route('qb.index') }}" 
                   class="w-1/2 text-center bg-gray-700/80 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200 block text-sm flex items-center justify-center">
                    Kembali
                </a>
                <button type="submit" class="w-1/2 bg-cyan-500 hover:bg-cyan-600 text-gray-900 font-bold py-2 px-4 rounded-lg shadow-lg shadow-cyan-500/20 transition duration-200 text-sm cursor-pointer">
                    Kirim Data
                </button>
            </div>
        </form>
    </div>

</body>
</html>