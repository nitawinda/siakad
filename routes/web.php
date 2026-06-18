<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\DosenController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'tambah']);
Route::post('/mahasiswa/store', [MahasiswaController::class, 'store']);
Route::get('/mahasiswa/edit/{id}', [MahasiswaController::class, 'edit']);
Route::post('/mahasiswa/update', [MahasiswaController::class, 'update']);
Route::get('/mahasiswa/hapus/{id}', [MahasiswaController::class, 'hapus']);



Route::get('/dosen', [DosenController::class, 'index']);
Route::get('/dosen/tambah', [DosenController::class, 'tambah']);
Route::post('/dosen/store', [DosenController::class, 'store']);
Route::get('/dosen/edit/{id}', [DosenController::class, 'edit']);
Route::post('/dosen/update', [DosenController::class, 'update']);
Route::get('/dosen/hapus/{id}', [DosenController::class, 'hapus']);



Route::get('/pembimbing-akademik', [PembimbingController::class, 'index']);
Route::get('/pembimbing-akademik/tambah', [PembimbingController::class, 'tambah']);
Route::post('/pembimbing-akademik/store', [PembimbingController::class, 'store']);
Route::get('/pembimbing-akademik/edit/{id}', [PembimbingController::class, 'edit']);
Route::post('/pembimbing-akademik/update', [PembimbingController::class, 'update']);
Route::get('/pembimbing-akademik/hapus/{id}', [PembimbingController::class, 'hapus']);