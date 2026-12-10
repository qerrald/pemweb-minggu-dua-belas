<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;

Route::get('/', [PegawaiController::class, 'index'])
    ->name('pegawai.index');

Route::get('/pegawai/tambah', [PegawaiController::class, 'createView'])
    ->name('pegawai.createView');

Route::post('/pegawai', [PegawaiController::class, 'create'])
    ->name('pegawai.store');