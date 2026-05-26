<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\LoginController;

Route::get('/produk', [ProdukController::class, 'index'])->middleware('auth')->name('list.produk');
Route::post('/produk', [ProdukController::class, 'store'])->middleware('auth')->name('store.produk');
Route::get('/api/produk', function () {
    return response()->json(\App\Models\Produk::orderBy('id', 'desc')->get());
});
Route::get('/registrasi', [LoginController::class, 'halamanregis'])->name('halaman.registrasi');
Route::post('/registrasi/submit', [LoginController::class, 'submitregistrasi'])->name('registrasi.submit');
Route::get('/login', [LoginController::class, 'halamanlogin'])->name('hal.login');
Route::post('/login', [LoginController::class, 'submitLogin'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');