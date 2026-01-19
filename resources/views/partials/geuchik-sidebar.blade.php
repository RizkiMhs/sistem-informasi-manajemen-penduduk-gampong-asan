<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 transform -translate-x-full transition-transform duration-300 md:translate-x-0 md:static md:inset-0 flex flex-col">
    
    <div class="h-20 flex items-center justify-between px-8 border-b border-slate-100">
        <div class="flex items-center gap-3">
            <div class="bg-emerald-600 p-2 rounded-lg text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <h1 class="font-bold text-lg text-slate-900 tracking-tight">EKSEKUTIF</h1>
                <p class="text-xs text-slate-500 font-medium">Panel Pimpinan</p>
            </div>
        </div>

        <button id="closeSidebarBtn" class="md:hidden text-slate-500 hover:text-red-500 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        
        <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Monitoring</p>
        
        <a href="{{ route('geuchik.dashboard') }}" 
           class="flex items-center px-4 py-3 rounded-xl transition-colors relative group {{ request()->routeIs('geuchik.dashboard') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('geuchik.dashboard') ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
            </svg>
            <span class="font-medium">Dashboard Grafik</span>
            @if(request()->routeIs('geuchik.dashboard'))
                <div class="absolute right-0 top-0 bottom-0 w-1 bg-emerald-600 rounded-l-full"></div>
            @endif
        </a>

        <a href="{{ route('geuchik.warga.index') }}" 
           class="flex items-center px-4 py-3 rounded-xl transition-colors relative group {{ request()->routeIs('geuchik.warga*') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('geuchik.warga*') ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span class="font-medium">Data Warga</span>
            @if(request()->routeIs('geuchik.warga*'))
                <div class="absolute right-0 top-0 bottom-0 w-1 bg-emerald-600 rounded-l-full"></div>
            @endif
        </a>

        <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-6">Otorisasi</p>

        <a href="{{ route('geuchik.validasi.index') }}" 
           class="flex items-center px-4 py-3 rounded-xl transition-colors relative group {{ request()->routeIs('geuchik.validasi*') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('geuchik.validasi*') ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">Validasi Usulan</span>
            @if(request()->routeIs('geuchik.validasi*'))
                <div class="absolute right-0 top-0 bottom-0 w-1 bg-emerald-600 rounded-l-full"></div>
            @endif
        </a>
        
        <a href="{{ route('geuchik.laporan.index') }}" 
           class="flex items-center px-4 py-3 rounded-xl transition-colors relative group {{ request()->routeIs('geuchik.laporan*') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('geuchik.laporan*') ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="font-medium">Laporan Musdes</span>
            @if(request()->routeIs('geuchik.laporan*'))
                <div class="absolute right-0 top-0 bottom-0 w-1 bg-emerald-600 rounded-l-full"></div>
            @endif
        </a>
    </nav>

    <div class="border-t border-slate-100 p-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Keluar Sistem
            </button>
        </form>
    </div>
</aside>

<div id="mobileOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden"></div>