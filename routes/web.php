<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\MyOrders;
use App\Livewire\ProductCatalog;
use App\Livewire\ShoppingCart;

Route::get('/', ProductCatalog::class)->name('home');

use App\Http\Controllers\DocumentController;

Route::middleware('auth')->group(function () {
    Route::get('/cart', ShoppingCart::class)->name('cart');
    Route::get('/document/{order}/{type}', [DocumentController::class, 'download'])->name('document.download');
});

Route::get('dashboard', MyOrders::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
