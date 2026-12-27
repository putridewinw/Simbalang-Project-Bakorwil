<?php
use App\Http\Controllers\{DashboardController, LoginController, PegawaiController, RekapController, TugasController};
use App\Http\Middleware\PeranMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'form'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/monitoring', [TugasController::class, 'index'])->name('tugas.index');
    Route::get('/prioritas', [TugasController::class, 'prioritas'])->name('tugas.prioritas');
    Route::patch('/tugas/{tugas}/progres', [TugasController::class, 'progres'])->name('tugas.progres');
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');

    Route::middleware(PeranMiddleware::class . ':sekretaris,kasubag')->group(function () {
        Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
        Route::get('/beban-kerja', [PegawaiController::class, 'beban'])->name('pegawai.beban');
        Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    });
});
