<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

Route::get('/laporan/semua', [LaporanController::class, 'cetakSemua'])
    ->name('laporan.semua');

Route::get('/', function () {
    return view('welcome');
});
