<?php

use App\Http\Controllers\HitungController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HitungController::class, 'operator']);   // halaman operator (input)
Route::get('/layar', [HitungController::class, 'layar']); // halaman proyektor (hanya lihat)
Route::get('/data', [HitungController::class, 'data']);

Route::post('/suara', [HitungController::class, 'store']);
Route::post('/suara/undo', [HitungController::class, 'undo']);
Route::post('/suara/reset', [HitungController::class, 'reset']);
