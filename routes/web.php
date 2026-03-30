<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BansosController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\WargaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root Redirect
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
    
    // Google Auth
    Route::get('auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('auth/google/callback', [GoogleAuthController::class, 'callback']);
});

Route::post('logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// Main Application Routes (Protected)
Route::middleware(['auth', 'verified', \App\Http\Middleware\EnsureRwContext::class])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Warga Module
    Route::prefix('warga')->name('warga.')->group(function () {
        Route::get('/', [WargaController::class, 'index'])->name('index');
        Route::get('/create', [WargaController::class, 'create'])->name('create');
        Route::post('/', [WargaController::class, 'store'])->name('store');
        Route::get('/import', fn() => view('pages.warga.import'))->name('form-import');
        Route::post('/import', [WargaController::class, 'import'])->name('import');
        Route::get('/export', [WargaController::class, 'export'])->name('export');
        Route::get('/autocomplete', [WargaController::class, 'autocomplete'])->name('autocomplete');
        Route::get('/{warga}', [WargaController::class, 'show'])->name('show');
        Route::get('/{warga}/edit', [WargaController::class, 'edit'])->name('edit');
        Route::put('/{warga}', [WargaController::class, 'update'])->name('update');
        Route::patch('/{warga}/verify', [WargaController::class, 'verify'])->name('verify');
        Route::delete('/{warga}', [WargaController::class, 'destroy'])->name('destroy');
    });

    // Surat Module
    Route::prefix('surat')->name('surat.')->group(function () {
        Route::get('/', [SuratController::class, 'index'])->name('index');
        Route::get('/create', [SuratController::class, 'create'])->name('create');
        Route::post('/', [SuratController::class, 'store'])->name('store');
        Route::get('/{surat}', [SuratController::class, 'show'])->name('show');
        Route::patch('/{surat}/setujui', [SuratController::class, 'setujui'])->name('setujui');
        Route::patch('/{surat}/tolak', [SuratController::class, 'tolak'])->name('tolak');
        Route::post('/{surat}/ttd', [SuratController::class, 'ttd'])->name('ttd');
        Route::get('/{surat}/cetak', [SuratController::class, 'cetak'])->name('cetak');
        Route::delete('/{surat}', [SuratController::class, 'destroy'])->name('destroy');
    });

    // Pengaduan Module
    Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
        Route::get('/', [PengaduanController::class, 'index'])->name('index');
        Route::get('/create', [PengaduanController::class, 'create'])->name('create');
        Route::post('/', [PengaduanController::class, 'store'])->name('store');
        Route::get('/{pengaduan}', [PengaduanController::class, 'show'])->name('show');
        Route::post('/{pengaduan}/tanggapan', [PengaduanController::class, 'tanggapi'])->name('tanggapi');
        Route::patch('/{pengaduan}/selesai', [PengaduanController::class, 'selesai'])->name('selesai');
        Route::post('/{pengaduan}/like', [PengaduanController::class, 'like'])->name('like');
        Route::delete('/{pengaduan}', [PengaduanController::class, 'destroy'])->name('destroy');
    });

    // Bansos Module
    Route::prefix('bansos')->name('bansos.')->group(function () {
        Route::get('/', [BansosController::class, 'index'])->name('index');
        Route::get('/create', [BansosController::class, 'create'])->name('create');
        Route::post('/', [BansosController::class, 'store'])->name('store');
        Route::get('/eligible', [BansosController::class, 'wargaEligible'])->name('eligible');
        Route::get('/{banso}', [BansosController::class, 'show'])->name('show');
        Route::get('/{banso}/edit', [BansosController::class, 'edit'])->name('edit');
        Route::get('/{banso}/export', [BansosController::class, 'export'])->name('export');
        Route::post('/{banso}/penerima', [BansosController::class, 'tambahPenerima'])->name('penerima.store');
        Route::delete('/{banso}/penerima/{warga}', [BansosController::class, 'hapusPenerima'])->name('penerima.destroy');
        Route::post('/{banso}/salurkan', [BansosController::class, 'salurkan'])->name('salurkan');
        Route::put('/{banso}', [BansosController::class, 'update'])->name('update');
        Route::delete('/{banso}', [BansosController::class, 'destroy'])->name('destroy');
    });

    // Agenda Module
    Route::prefix('agenda')->name('agenda.')->group(function () {
        Route::get('/', [AgendaController::class, 'index'])->name('index');
        Route::get('/create', [AgendaController::class, 'create'])->name('create');
        Route::post('/', [AgendaController::class, 'store'])->name('store');
        Route::get('/{agenda}', [AgendaController::class, 'show'])->name('show');
        Route::get('/{agenda}/edit', [AgendaController::class, 'edit'])->name('edit');
        Route::put('/{agenda}', [AgendaController::class, 'update'])->name('update');
        Route::patch('/{agenda}/publish', [AgendaController::class, 'publish'])->name('publish');
        Route::post('/{agenda}/absensi', [AgendaController::class, 'absensi'])->name('absensi');
        Route::delete('/{agenda}', [AgendaController::class, 'destroy'])->name('destroy');
    });

    // Forum Module
    Route::prefix('forum')->name('forum.')->group(function () {
        Route::get('/', [ForumController::class, 'index'])->name('index');
        Route::post('/', [ForumController::class, 'store'])->name('store');
        Route::get('/{forum}', [ForumController::class, 'show'])->name('show');
        Route::post('/{forum}/komentar', [ForumController::class, 'komentar'])->name('komentar');
        Route::post('/{forum}/like', [ForumController::class, 'like'])->name('like');
        Route::patch('/{forum}/pin', [ForumController::class, 'pin'])->name('pin');
        Route::delete('/{forum}', [ForumController::class, 'destroy'])->name('destroy');
    });

});

// Media Serve Route (Secure access to private disk)
Route::get('/media/serve', [MediaController::class, 'serve'])->name('media.serve');