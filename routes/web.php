<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        "title" => "Home"
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "name" => "Putra Aditama",
        "nim"  => "13242520063",
        "prodi"=> "Teknologi Informasi",
        "gambar"=> "Naruto.jfif"
    ]);
});

Route::get('/kontak', function () {
    return view('Kontak', [
        "title" => "Kontak"
    ]);
});



Route::get('/berita', [BeritaController::class, 'tampilBerita']);
Route::get('/berita/{slug}', [BeritaController::class,'getBerita']);

Route::get('/mahasiswa',[MahasiswaController::class, 'index'])->name('mahasiswa');
//insert
Route::get('/tambahmahasiswa',[MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');
Route::POST('/insertmahasiswa',[MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');
//edit
Route::get('/tampildata/{id}',[MahasiswaController::class, 'getMahasiswa'])->name('tampildata');
Route::POST('/editdata/{id}',[MahasiswaController::class, 'editdata'])->name('editdata');
//hapus
Route::get('/hapusdata/{id}',[MahasiswaController::class, 'hapusdata'])->name('hapusdata');
