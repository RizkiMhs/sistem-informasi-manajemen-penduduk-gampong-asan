<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPADES Gampong Asan')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="flex h-screen overflow-hidden">
        
        @include('partials.sidebar')

        <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
            
            @include('partials.header')

            <div class="flex-1 overflow-y-auto p-8">
                @yield('content')
                
                <div class="mt-8 text-center text-xs text-slate-400">
                    &copy; {{ date('Y') }} Sistem Informasi Gampong Asan.
                </div>
            </div>

        </main>
    </div>
<script>
        // Ambil elemen
        const sidebar = document.getElementById('sidebar');
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');
        const overlay = document.getElementById('mobileOverlay');

        // Fungsi Buka Sidebar
        openBtn.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full'); // Hapus class sembunyi
            overlay.classList.remove('hidden'); // Tampilkan background gelap
        });

        // Fungsi Tutup Sidebar (Klik tombol X atau Klik Background Gelap)
        function closeSidebar() {
            sidebar.classList.add('-translate-x-full'); // Tambah class sembunyi
            overlay.classList.add('hidden'); // Sembunyikan background gelap
        }

        closeBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);
    </script>
</body>
</html>
