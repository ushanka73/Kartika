<?php

use Illuminate\Support\Facades\Route;

use App\Models\Jadwal;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\KeluhanController;


Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/jadwal',[JadwalController::class, 'index'])->name('jadwal');
    Route::get('/materi',[MateriController::class, 'index'])->name('materi');

    Route::middleware('role:admin')->group(function () {
        Route::resource('kelas', KelasController::class);
        Route::resource('siswa', SiswaController::class);
        Route::resource('guru', GuruController::class);
        Route::resource('mata-pelajaran', MataPelajaranController::class);
        Route::resource('jadwal',JadwalController::class)-> only(['store','update','destroy']);
        Route::resource('keluhan', KeluhanController::class)->only(['update']);
        Route::resource('pengumuman', PengumumanController::class);
    });

    Route::middleware('role:guru')->group(function () {
        Route::resource('materi', MateriController::class)->only(['store', 'update', 'destroy']);
        Route::resource('nilai', NilaiController::class)->only(['store', 'update', 'destroy']);
    });

    Route::middleware('role:siswa')->group(function () {
        Route::resource('keluhan', KeluhanController::class)->only(['store', 'destroy']);
    });

    Route::middleware('role:guru,siswa')->group(function(){
        Route::get('nilai',[NilaiController::class, 'index'])->name('nilai');
    });

    Route::middleware('role:admin,guru')->group(function(){
        Route::get('pengumuman',[PengumumanController::class, 'index'])->name('pengumuman.index');
    });

    Route::middleware('role:guru,siswa,admin')->group(function(){
        Route::get('keluhan',[KeluhanController::class, 'index'])->name('keluhan');
    });
});
