<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [ProdukController::class, 'dashboard'])
    ->name('dashboard');

Route::resource('produk', ProdukController::class)
    ->except(['show']);
