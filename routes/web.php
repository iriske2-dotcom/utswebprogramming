<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KampusController;

Route::get('/', [KampusController::class, 'index'])->name('home');
Route::get('/profil', [KampusController::class, 'profil'])->name('profil');
Route::get('/akademik', [KampusController::class, 'akademik'])->name('akademik');
Route::get('/fasilitas', [KampusController::class, 'fasilitas'])->name('fasilitas');
Route::get('/kontak', [KampusController::class, 'kontak'])->name('kontak');