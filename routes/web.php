<?php

use App\Http\Controllers\BelajarController;
use App\Http\Controllers\BelajarController2;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MhsController;
use App\Http\Controllers\PesanTiketController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/blog', function () {
//     return view('blog');
// });

Route::get('/mhs', [MhsController::class, 'index']);

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/biodata', [MahasiswaController::class, 'biodata']);

Route::get('/blog', [BlogController::class, 'index']);
Route::get('/tentang', [BlogController::class, 'tentang']);
Route::get('/kontak', [BlogController::class, 'kontak']);

Route::get('formulir', [BelajarController::class, 'index']);
Route::get('formulir/hasil', [BelajarController::class, 'hasil']);

Route::get('formulirpendaftaran', [BelajarController2::class, 'index']);
Route::get('formulirpendaftaran/hasil', [BelajarController2::class, 'hasil']);

Route::get('/booking', [BookingController::class, 'booking']);
Route::post('/hasil', [BookingController::class, 'hasil']);

Route::get('/formpesantiket', [PesanTiketController::class, 'form']);
Route::post('/hasilpesantiket', [PesanTiketController::class, 'hasil']);

Route::get('/karyawan', [KaryawanController::class, 'index']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';