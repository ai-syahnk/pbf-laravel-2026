<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MhsController;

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
