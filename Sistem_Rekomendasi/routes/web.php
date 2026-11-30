<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BukuController::class, 'index'])->name('buku.index');
Route::post('/rekomendasi', [BukuController::class, 'rekomendasi'])->name('buku.rekomendasi');