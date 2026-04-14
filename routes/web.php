<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Home')->name('home');
Route::inertia('/category/games', 'Category', ['category' => 'games'])->name('category.games');
Route::inertia('/category/digital', 'Category', ['category' => 'digital'])->name('category.digital');
Route::inertia('/category/{category}', 'Category')->name('category');
Route::inertia('/product/{id}', 'ProductDetail')->name('product.detail');
Route::inertia('/profile', 'Profile')->name('profile');
Route::inertia('/transactions', 'Transactions')->name('transactions');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
