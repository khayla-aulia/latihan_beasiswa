<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;

Route::get('/', [PendaftaranController::class, 'welcome'])->name('welcome');
Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran');
Route::post('/daftar', [PendaftaranController::class, 'daftar'])->name('daftar');
Route::get('/hasil/{id}', [PendaftaranController::class, 'hasil'])->name('hasil');
