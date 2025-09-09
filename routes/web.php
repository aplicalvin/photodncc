<?php

use App\Http\Controllers\DataPhotoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoboothController;


Route::get('/', function () {
    return view('photo');
});

Route::get('/photo', function () {
    return view('photo');
});

Route::post('/photobooth/save', [PhotoboothController::class, 'store'])->name('photobooth.store');

// Route untuk menampilkan halaman admin
Route::get('/admin', [DataPhotoController::class, 'index']);

// Route untuk memproses update data (dari modal edit)
Route::put('/photobooth/{id}', [DataPhotoController::class, 'update'])->name('photobooth.update');

// Route untuk memproses hapus data (dari modal konfirmasi hapus)
Route::delete('/photobooth/{id}', [DataPhotoController::class, 'destroy'])->name('photobooth.destroy');
