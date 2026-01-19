<header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-4 md:px-8 sticky top-0 z-20">
    
    <div class="flex items-center gap-4">
        <button id="openSidebarBtn" class="md:hidden text-slate-600 hover:text-emerald-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <h2 class="text-lg md:text-xl font-bold text-slate-800">@yield('page_title', 'Dashboard Pimpinan')</h2>
    </div>
    
    <div class="flex items-center gap-4">
        <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
            <div class="text-right hidden sm:block">
                <p class="text-sm font-bold text-slate-700">{{ Auth::user()->nama_lengkap }}</p>
                <p class="text-xs text-slate-500">Geuchik Gampong</p>
            </div>
            <div class="h-10 w-10 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 font-bold border-2 border-white shadow-sm">
                {{ substr(Auth::user()->nama_lengkap, 0, 1) }}
            </div>
        </div>
    </div>
</header>