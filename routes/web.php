<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\AdminReservasiController;
use App\Http\Controllers\AdminLaboratoriumController;
use App\Http\Controllers\AdminFasilitasController;
use App\Http\Controllers\AdminJadwalController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\RegisterController;


Route::get('/', function () {
    $labs = \App\Models\Laboratorium::where('status', 'aktif')
        ->orderBy('id_lab', 'desc')
        ->take(3)
        ->get();

    return view('beranda', compact('labs'));
})->name('beranda');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.proses');

Route::get('/admin', function () {
    $menunggu       = \App\Models\Reservasi::where('status', 'menunggu')->count();
    $totalReservasi = \App\Models\Reservasi::count();
    $labAktif       = \App\Models\Laboratorium::where('status', 'aktif')->count();
    $totalPengguna  = \App\Models\User::where('role', 'pengguna')->count();

    $perluDiproses = \App\Models\Reservasi::with('laboratorium')
        ->where('status', 'menunggu')
        ->orderBy('tanggal')
        ->take(5)
        ->get();

    return view('admin.dashboard', compact('menunggu', 'totalReservasi', 'labAktif', 'totalPengguna', 'perluDiproses'));
})->name('admin.dashboard')->middleware(['auth', 'role:admin']);

Route::get('/pengguna', function () {
    $id = auth()->id();

    $ringkas = \App\Models\Reservasi::where('id_user', $id)
        ->selectRaw('status, count(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    $terbaru = \App\Models\Reservasi::with('laboratorium')
        ->where('id_user', $id)
        ->latest()
        ->take(3)
        ->get();

    return view('pengguna.dashboard', compact('ringkas', 'terbaru'));
})->name('pengguna.dashboard')->middleware(['auth', 'role:pengguna']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Laboratorium routes
Route::get('/laboratorium', [LaboratoriumController::class, 'index'])
    ->name('laboratorium.index');

Route::get('/laboratorium/{laboratorium}', [LaboratoriumController::class, 'show'])->name('laboratorium.show');

Route::get('/laboratorium/{laboratorium}/reservasi', [ReservasiController::class, 'create'])
    ->name('reservasi.create')
    ->middleware(['auth', 'role:pengguna']);

Route::post('/laboratorium/{laboratorium}/reservasi', [ReservasiController::class, 'store'])
    ->name('reservasi.store')
    ->middleware(['auth', 'role:pengguna']);

Route::get('/reservasi', [ReservasiController::class, 'index'])
    ->name('reservasi.index')
    ->middleware(['auth', 'role:pengguna']);

Route::patch('/reservasi/{reservasi}/batal', [ReservasiController::class, 'batal'])
    ->name('reservasi.batal')
    ->middleware(['auth', 'role:pengguna']);

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
        Route::patch('/reservasi/{reservasi}/setujui', [AdminReservasiController::class, 'setujui'])->name('reservasi.setujui');
        Route::patch('/reservasi/{reservasi}/tolak', [AdminReservasiController::class, 'tolak'])->name('reservasi.tolak');
        Route::resource('laboratorium', AdminLaboratoriumController::class)->except('show');

        Route::resource('fasilitas', AdminFasilitasController::class)
            ->except('show')
            ->parameters(['fasilitas' => 'fasilitas']);

        Route::get('/laboratorium/{laboratorium}/fasilitas', [AdminLaboratoriumController::class, 'fasilitas'])
            ->name('laboratorium.fasilitas');
        Route::put('/laboratorium/{laboratorium}/fasilitas', [AdminLaboratoriumController::class, 'simpanFasilitas'])
            ->name('laboratorium.fasilitas.simpan');

        Route::resource('laboratorium.jadwal', AdminJadwalController::class)
            ->shallow()
            ->except('show');

        Route::get('laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
        Route::post('laporan', [AdminLaporanController::class, 'buat'])->name('laporan.buat');
        Route::get('laporan/{laporan}', [AdminLaporanController::class, 'show'])->name('laporan.show');
    });



