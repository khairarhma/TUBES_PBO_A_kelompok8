<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

Route::get('/layanan/get-all', [LayananController::class, 'index']);
Route::put('/layanan/{id}', [LayananController::class, 'update']);

Route::get('/status/get-all', [StatusController::class, 'index']);

Route::get('/pelanggan/get-all', [PelangganController::class, 'index']);
Route::post('/pelanggan/create', [PelangganController::class, 'store']);
Route::get('/pelanggan/{id}', [PelangganController::class, 'show']);
Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy']);
Route::post('/pelanggan/{id}/hewan', [HewanController::class, 'store']);

Route::get('/hewan/get-all', [HewanController::class, 'index']);

Route::get('/antrian/get-all', [AntrianController::class, 'index']);
Route::post('/antrian/create', [AntrianController::class, 'store']);
Route::post('/antrian/panggil', [AntrianController::class, 'panggil']);
Route::get('/antrian/{id}', [AntrianController::class, 'show']);
Route::put('/antrian/{id}/mulai', [AntrianController::class, 'mulai']);
Route::put('/antrian/{id}/selesai', [AntrianController::class, 'selesai']);
Route::put('/antrian/{id}/batal', [AntrianController::class, 'batal']);
Route::delete('/antrian/{id}', [AntrianController::class, 'destroy']);
