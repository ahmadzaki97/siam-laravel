<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;

// =====================================
// ROUTE UNTUK PENGGUNA YANG BELUM LOGIN
// =====================================

Route::middleware('guest')->group(function () {

    // Menampilkan halaman Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    // Memproses Register
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    // Menampilkan halaman Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Memproses Login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// =====================================
// ROUTE UNTUK PENGGUNA YANG SUDAH LOGIN
// =====================================

Route::middleware('auth')->group(function () {

    // Route Dashboard
    Route::get('/', function () {

        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahProgramStudi = ProgramStudi::count();

        return view('dashboard', compact(
            'jumlahMahasiswa',
            'jumlahProgramStudi'
        ));

    })->name('dashboard');

    // Route menampilkan data mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa.index');

    // Route menampilkan form tambah mahasiswa
    Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'create']);

    // Route menyimpan data mahasiswa
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
        ->name('mahasiswa.store');

    // Menampilkan Form Edit Mahasiswa
    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])
        ->name('mahasiswa.edit');

    // Memproses Update Data Mahasiswa
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])
        ->name('mahasiswa.update');

    // Menghapus Data Mahasiswa
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])
        ->name('mahasiswa.destroy');

    // Route Export PDF berdasarkan pencarian dan filtering
    Route::get('/mahasiswa/export-filtered', [MahasiswaController::class, 'exportFiltered'])
        ->name('mahasiswa.export.filtered');

    // Route Export seluruh data mahasiswa
    Route::get('/mahasiswa/export-all', [MahasiswaController::class, 'exportAll'])
        ->name('mahasiswa.export.all');
    
        // Route Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
