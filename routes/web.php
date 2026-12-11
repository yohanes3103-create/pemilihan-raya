<?php

use App\Http\Controllers\HitungController;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', [HitungController::class, 'operator']);     // halaman operator (input)
Route::get('/layar', [HitungController::class, 'layar']);   // halaman proyektor (hanya lihat)
Route::get('/data', [HitungController::class, 'data']);

Route::post('/suara', [HitungController::class, 'store']);
Route::post('/suara/undo', [HitungController::class, 'undo']);

Route::get('/setup-admin-rahasia', function () {
    Artisan::call('migrate', ['--force' => true]);
    Artisan::call('storage:link');
    
    User::updateOrCreate(
        ['email' => 'yohanes3103@gmail.com'],
        [
            'name' => 'Admin Misdinar',
            'password' => Hash::make('ZIAREK'),
        ]
    );

    return 'Database dan akun admin berhasil dibuat!';
});