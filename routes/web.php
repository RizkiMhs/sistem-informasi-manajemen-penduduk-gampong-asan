<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Tambahkan baris ini agar 'Auth::' dikenali
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KartuKeluargaController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\ProfilEkonomiController;
use App\Http\Controllers\GeuchikValidasiController;
use App\Http\Controllers\BansosController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ManajemenUserController;
use App\Http\Controllers\GeuchikDataWargaController;
use App\Http\Controllers\GeuchikLaporanController;
use App\Http\Controllers\GeuchikDashboardController;


use App\Http\Controllers\HomeController; // Tambahkan ini

// --- HALAMAN PUBLIK (Bisa diakses tanpa Login) ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cek-bansos', [HomeController::class, 'cekBansos'])->name('cek.bansos');

// Route Auth (Login) tetap sama...
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Route Khusus Member (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- GROUP ADMIN ---
    Route::prefix('admin')->name('admin.')->group(function () {
        // Dashboard Admin
        Route::get('/dashboard', function () {
            if (Auth::user()->role !== 'admin') abort(403);

            // AMBIL DATA STATISTIK REAL-TIME
            $totalKK = \App\Models\TbKartuKeluarga::count();
            $totalPenduduk = \App\Models\TbPenduduk::where('status_mutasi', 'hidup')->count();
            $totalBansos = \App\Models\TbRiwayatBansos::where('status_aktif', 'aktif')->count();
            
            // Hitung Target Input (Misal target 100 KK, ini contoh persentase)
            // Atau bisa diganti statistik lain, misal jumlah warga miskin
            $totalMiskin = \App\Models\TbProfilEkonomi::where('rekomendasi_sistem', 'layak')->count();

            return view('admin.dashboard', compact('totalKK', 'totalPenduduk', 'totalBansos', 'totalMiskin'));
        })->name('dashboard');

        // === TAMBAHKAN INI (Route Master KK) ===
        Route::resource('kk', KartuKeluargaController::class);
        // Cukup 'kk.import', nanti otomatis jadi 'admin.kk.import'
        Route::post('kk/import', [KartuKeluargaController::class, 'import'])->name('kk.import');

        // ... route penduduk
        Route::resource('penduduk', PendudukController::class)->except(['show']);

        // === TAMBAHKAN INI (Route Profil Ekonomi) ===
        Route::get('profil/create/{no_kk}', [ProfilEkonomiController::class, 'create'])->name('profil.create');
        Route::post('profil', [ProfilEkonomiController::class, 'store'])->name('profil.store');
        // Tambahkan baris ini
        Route::get('profil', [ProfilEkonomiController::class, 'index'])->name('profil.index');
        // ... (Route Profil Ekonomi sebelumnya)

        // === TAMBAHKAN INI (Route Bansos) ===
        Route::resource('bansos', BansosController::class);
        // === Route Laporan ===
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak-kk/{no_kk}', [LaporanController::class, 'cetakKK'])->name('laporan.cetak_kk');
        Route::get('/laporan/cetak-musdes', [LaporanController::class, 'cetakMusdes'])->name('laporan.cetak_musdes');

        // ... route bansos & laporan

        // 3. ROUTE MANAJEMEN USER (Baru)
        Route::resource('users', ManajemenUserController::class)->except(['show', 'edit', 'update']);
    });

    // --- GROUP GEUCHIK ---
    Route::prefix('geuchik')->name('geuchik.')->group(function () {
        
        // Dashboard (Yang sudah ada)
        // Route::get('/dashboard', function () {
        //     if (Auth::user()->role !== 'geuchik') abort(403);
            
        //     // Update sedikit agar dashboard menghitung jumlah pending sungguhan
        //     $jumlahPending = \App\Models\TbProfilEkonomi::where('validasi_geuchik', 'pending')->count();
            
        //     return view('geuchik.dashboard', compact('jumlahPending'));
        // })->name('dashboard');
        // DASHBOARD (Sekarang memanggil Controller)
        Route::get('/dashboard', [GeuchikDashboardController::class, 'index'])->name('dashboard');

        // === TAMBAHKAN INI (Route Validasi) ===
        Route::get('/validasi', [GeuchikValidasiController::class, 'index'])->name('validasi.index');
        Route::post('/validasi/{id}/approve', [GeuchikValidasiController::class, 'approve'])->name('validasi.approve');
        Route::post('/validasi/{id}/reject', [GeuchikValidasiController::class, 'reject'])->name('validasi.reject');

        // Update Route Warga (tambahkan method show)
        Route::get('/warga', [GeuchikDataWargaController::class, 'index'])->name('warga.index');
        Route::get('/warga/{no_kk}', [GeuchikDataWargaController::class, 'show'])->name('warga.show'); // <--- TAMBAHAN

        // 4. ROUTE LAPORAN (Baru)
        Route::get('/laporan', [GeuchikLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [GeuchikLaporanController::class, 'cetakMusdes'])->name('laporan.cetak');

    });
});