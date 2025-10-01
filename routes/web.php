<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProfileController;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    route::get('/mahasiswa', [MahasiswaController::class, 'index']);
    route::get('/mahasiswa/create', [MahasiswaController::class, 'create']);
    Route::post('/mahasiswa/store', [MahasiswaController::class, 'store']); // Proses tambah data mahasiswa
    Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit']); // menampilkan view edit
    Route::put('/mahasiswa/{mahasiswa}/update', [MahasiswaController::class, 'update']); // proses update data mahasiswa
    Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy']); //
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';
