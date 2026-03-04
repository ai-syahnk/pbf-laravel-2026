<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MhsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/blog', function () {
    return view('blog');
});

Route::get('/mhs', [MhsController::class, 'index']);
