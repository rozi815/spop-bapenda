<?php

use App\Http\Controllers\SpopController;
use Illuminate\Support\Facades\Route;

// Redirect halaman utama ke daftar SPOP
Route::get('/', fn() => redirect()->route('spop.index'));

// Rute CRUD bawaan Laravel (Index, Create, Store, Show, Edit, Update, Destroy)
Route::resource('spop', SpopController::class);

// Rute Khusus untuk Cetak dan Unduh PDF
Route::get('spop/{spop}/pdf', [SpopController::class, 'pdf'])->name('spop.pdf');
Route::get('spop/{spop}/download', [SpopController::class, 'download'])->name('spop.download');

// Rute untuk link publik PDF (bisa diakses tanpa login) dan Share ke WhatsApp
Route::get('spop/{spop}/share-wa', [SpopController::class, 'shareWa'])->name('spop.share_wa');

// Rute untuk OCR KTP otomatis isi form menggunakan Gemini AI
Route::post('spop/ocr-ktp', [SpopController::class, 'ocrKtp'])->name('spop.ocr_ktp');