<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrestasiController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GalleryController;

Auth::routes([
    'register' => false,
    'reset'    => false,
]);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about', [
        'name' => 'Tariq Hifzhillah',
        'email' => 'tariqhifzh@gmail.com'
    ]);
});
Route::get('/prestasi', [PrestasiController::class, 'index'])->name('prestasi.index');
Route::get('/prestasi/search', [PrestasiController::class, 'search'])->name('prestasi.search');
Route::get('/prestasi/create', [PrestasiController::class, 'create'])->name('prestasi.create');
Route::post('/prestasi', [PrestasiController::class, 'store'])->name('prestasi.store');
Route::get('/prestasi/edit/{id}', [PrestasiController::class, 'edit'])->name('prestasi.edit');
Route::put('/prestasi/{id}', [PrestasiController::class, 'update'])->name('prestasi.update');
Route::delete('/prestasi/{id}', [PrestasiController::class, 'destroy'])->name('prestasi.destroy');
Route::get('/daftar-prestasi', [PrestasiController::class, 'daftar'])->name('prestasi.daftar');
Route::get('/detail-prestasi/{slug}', [PrestasiController::class, 'detail'])->name('prestasi.detail');

Route::resource('users', UserController::class)->except(['show']);
Route::resource('gallery', GalleryController::class)->except(['show']);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
