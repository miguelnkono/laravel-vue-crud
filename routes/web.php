<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// this will create a group route. Those authorize to access them are authenticated and verified
// users.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('products', [ProductController::class, 'Index'])->name('products.index');
    Route::get('products/create', [ProductController::class, 'Create'])->name('products.create');
    Route::post('products', [ProductController::class, 'Store'])->name('products.store');
    Route::get('products/{product}/edit', [ProductController::class, 'Edit'])->name('products.edit');
    Route::put('products/{product}', [ProductController::class, 'Update'])->name('products.update');
    Route::delete('products/{product}', [ProductController::class, 'Destroy'])->name('products.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
