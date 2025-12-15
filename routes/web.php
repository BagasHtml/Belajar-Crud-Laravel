<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\lifeController;
use App\Http\Controllers\bukuController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return view('halo');
});

Route::get('/buku', [bukuController::class, 'index'])->name('buku.index');
Route::post('/buku', [bukuController::class, 'store'])->name('buku.store');
Route::get('/buku{id}/edit', [bukuController::class, 'edit'])->name('buku.edit');
Route::put('/buku{id}/update', [bukuController::class, 'update'])->name('buku.update');
Route::delete('/buku{id}/delete', [bukuController::class, 'destroy'])->name('buku.delete');
