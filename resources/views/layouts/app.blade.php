<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aspirasi HMIT') | HMIT</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 antialiased bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-50 via-slate-50 to-slate-50">

    <!-- Header / Navbar -->
    <nav class="sticky top-0 z-50 w-full glass-card border-b border-slate-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.05)]">
        <div class="max-w-6xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-blue-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="font-extrabold text-xl text-slate-900 tracking-tight">ASPIRASI <span class="text-blue-600 font-medium">HMIT</span></span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('aspirasi.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-950 transition-all duration-200 transform active:scale-95">Dashboard</a>
                <a href="{{ route('aspirasi.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-2xl shadow-md hover:shadow-lg transition-all duration-300 transform active:scale-95">
                    Kirim Aspirasi
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto py-12 px-6">
        
        <!-- Alerts (Success & Validation Errors) -->
        @if(session('success'))
            <div class="mb-8 p-5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-3xl flex items-center shadow-sm animate-pulse-once">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 mr-3 text-emerald-600 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-8 p-5 bg-rose-50 border border-rose-200 text-rose-800 rounded-3xl shadow-sm">
                <div class="flex items-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 mr-3 text-rose-600 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="font-bold text-sm">Ada kesalahan pada input Anda:</span>
                </div>
                <ul class="list-disc pl-9 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Dynamic Content -->
        @yield('content')

    </main>

    <footer class="text-center py-8 text-xs text-slate-400 font-medium mt-12">
        &copy; {{ date('Y') }} HMIT. Dibuat dengan penuh dedikasi untuk seluruh mahasiswa Informatika.
    </footer>

</body>
</html>
