<?php

use App\Http\Controllers\HalamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HalamanController::class, 'index']);

Route::get('/dashboard', [HalamanController::class, 'dashboard']);
Route::get('/pengelolaan', [HalamanController::class, 'pengelolaan']);
Route::get('/profil', [HalamanController::class, 'profil']);
Route::get('/booking', [HalamanController::class, 'booking']);
Route::get('/katalog', [HalamanController::class, 'katalog']);