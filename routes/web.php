<?php

use App\Http\Controllers\MapelFrontendController;
use App\Http\Controllers\NilaiFrontendController;
use App\Http\Controllers\SiswaFrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/nilai/index', [NilaiFrontendController::class, 'index'])->name('nilai.index');
Route::get('/nilai/edit/{id}', [NilaiFrontendController::class, 'edit'])->name('nilai.edit');
Route::put('/nilai/update/{id}', [NilaiFrontendController::class, 'update'])->name('nilai.update');
Route::post('/nilai/store', [NilaiFrontendController::class, 'store'])->name('nilai.store');
Route::delete('/nilai/{id}', [NilaiFrontendController::class, 'destroy'])->name('nilai.destroy');

Route::get('/siswa/index', [SiswaFrontendController::class, 'index'])->name('siswa.index');
Route::get('/siswa/edit/{id}', [SiswaFrontendController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/update/{id}', [SiswaFrontendController::class, 'update'])->name('siswa.update');
Route::post('/siswa/store', [SiswaFrontendController::class, 'store'])->name('siswa.store');
Route::delete('/siswa/destroy/{id}', [SiswaFrontendController::class, 'destroy'])->name('siswa.destroy');

Route::get('/mapel/index', [MapelFrontendController::class, 'index'])->name('mapel.index');
Route::post('/mapel/store', [MapelFrontendController::class, 'store'])->name('mapel.store');
Route::delete('/mapel/destroy/{id}', [MapelFrontendController::class, 'destroy'])->name('mapel.destroy');
