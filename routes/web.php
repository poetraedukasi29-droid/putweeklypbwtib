<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ==========================
// FRONTEND
// ==========================

Route::get('/', function () {
    return view('home', [
        'title' => 'Home'
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        'title' => 'Profile',
        'name' => 'Putra Aditama',
        'nim' => '13242520063',
        'prodi' => 'Teknologi Informasi',
        'gambar' => 'Naruto.jfif'
    ]);
});

Route::get('/kontak', function () {
    return view('Kontak', [
        'title' => 'Kontak'
    ]);
});

Route::get('/berita', [BeritaController::class, 'tampilBerita']);

Route::get('/berita/{slug}', [
    BeritaController::class,
    'getBerita'
]);

Route::get('/login', [AuthController::class, 'login'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'authenticate'])
            ->name('login.process');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

// ==========================
// BACKEND
// ==========================

Route::middleware(['auth', 'admin'])
    ->prefix('backend')
    ->group(function () {

        Route::get('/mahasiswa',
            [MahasiswaController::class, 'index']
        )->name('mahasiswa');

        Route::get('/tambahmahasiswa',
            [MahasiswaController::class, 'tambahmahasiswa']
        )->name('tambahmahasiswa');

        Route::post('/insertmahasiswa',
            [MahasiswaController::class, 'insertmahasiswa']
        )->name('insertmahasiswa');

        Route::get('/tampildata/{id}',
            [MahasiswaController::class, 'getMahasiswa']
        )->name('tampildata');

        Route::post('/editdata/{id}',
            [MahasiswaController::class, 'editdata']
        )->name('editdata');

        Route::delete('/hapusdata/{id}',
            [MahasiswaController::class, 'hapusdata']
        )->name('hapusdata');
    });