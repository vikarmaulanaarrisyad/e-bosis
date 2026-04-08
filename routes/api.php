<?php

use App\Http\Controllers\JenisBelanjaController;
use App\Http\Controllers\KegiatanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/kegiatan-tersedia', [KegiatanController::class, 'tersedia']);
Route::get('/jenis-belanja-tersedia', [JenisBelanjaController::class, 'tersedia']);
