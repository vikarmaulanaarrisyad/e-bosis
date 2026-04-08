<?php

use App\Http\Controllers\{
    BelanjaController,
    BelanjaDetailController,
    DashboardController,
    JenisBelanjaController,
    KegiatanController,
    PendapatanController
};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Kegiatan
    Route::get('/kegiatan/data', [KegiatanController::class, 'data'])->name('kegiatan.data');
    Route::resource('/kegiatan', KegiatanController::class);
    Route::post('/kegiatan/delete-selected', [KegiatanController::class, 'deleteSelected'])->name('kegiatan.deleteSelected');

    // Pendapatan
    Route::get('/pendapatan/data', [PendapatanController::class, 'data'])->name('pendapatan.data');
    Route::resource('/pendapatan', PendapatanController::class);
    Route::post('/pendapatan/delete-selected', [PendapatanController::class, 'deleteSelected'])->name('pendapatan.deleteSelected');
    Route::put('/pendapatan/{id}/update-status', [PendapatanController::class, 'updateStatus'])->name('pendapatan.updateStatus');

    // Belanja
    Route::get('/belanja/data', [BelanjaController::class, 'data'])->name('belanja.data');
    Route::resource('/belanja', BelanjaController::class);
    Route::get('/belanja/{id}/detail', [BelanjaController::class, 'detail'])->name('belanja.detail');
    Route::post('/belanja/delete-selected', [BelanjaController::class, 'deleteSelected'])->name('belanja.deleteSelected');

    // Jenis Belanja
    Route::get('/jenis-belanja/data', [JenisBelanjaController::class, 'data'])->name('jenis-belanja.data');
    Route::resource('/jenis-belanja', JenisBelanjaController::class);
    Route::post('/jenis-belanja/delete-selected', [JenisBelanjaController::class, 'deleteSelected'])->name('jenis-belanja.deleteSelected');

    // Belanja Detail
    Route::get('/belanja-detail/data', [BelanjaDetailController::class, 'data'])->name('belanja-detail.data');
    Route::resource('/belanja-detail', BelanjaDetailController::class);
    Route::post('/belanja-detail/delete-selected', [BelanjaDetailController::class, 'deleteSelected'])->name('belanja-detail.deleteSelected');
});
