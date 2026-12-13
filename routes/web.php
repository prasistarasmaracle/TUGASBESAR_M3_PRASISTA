<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AlamatController;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::resource('pelanggan', PelangganController::class)
        ->except(['destroy']);

    Route::delete('/pelanggan/{pelanggan}',
        [PelangganController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('pelanggan.destroy');

    Route::resource('alamat', AlamatController::class);
});

require __DIR__.'/auth.php';

Route::get('/api/pelanggan', function () {
    return response()->json([
        'status' => 'success',
        'total_pelanggan' => Pelanggan::count()
    ]);
});