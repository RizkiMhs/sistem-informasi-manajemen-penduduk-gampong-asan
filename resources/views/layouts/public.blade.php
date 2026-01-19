<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPADES Gampong Asan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-600 p-2 rounded-lg text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-xl text-slate-900 tracking-tight">GAMPONG ASAN</h1>
                        <p class="text-xs text-slate-500 font-medium tracking-wide">Sistem Pelayanan Desa</p>
                    </div>
                </div>
                
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">Beranda</a>
                    <a href="{{ route('cek.bansos') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">Cek Bansos</a>
                    
                    @auth
                        <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('geuchik.dashboard') }}" class="px-5 py-2.5 bg-blue-600 text-white rounded-full text-sm font-bold hover:bg-blue-700 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 border border-slate-300 text-slate-700 rounded-full text-sm font-bold hover:border-blue-600 hover:text-blue-600 transition">Login Petugas</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-20 min-h-screen flex flex-col">
        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="bg-white border-t border-slate-200 py-8 mt-12">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} Pemerintah Gampong Asan. Kecamatan Samudera.</p>
            </div>
        </footer>
    </div>

</body>
</html>