<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ViewerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public 360° Viewer Routes
Route::get('/view/{token}', [ViewerController::class, 'show'])->name('viewer.show');
Route::get('/embed/{token}', [ViewerController::class, 'embed'])->name('viewer.embed');
Route::get('/api/viewer/{token}/images', [ViewerController::class, 'images'])->name('viewer.images');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::patch('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Product Upload & Processing
    Route::get('/products/{product}/upload', [ProductController::class, 'upload'])->name('products.upload');
    Route::post('/products/{product}/upload', [ProductController::class, 'uploadImages'])->name('products.upload.images');
    Route::post('/products/{product}/process', [ProductController::class, 'process'])->name('products.process');

    // Image Management
    Route::post('/products/{product}/reorder', [ProductController::class, 'reorderImages'])->name('products.reorder');
    Route::delete('/products/{product}/images/{image}', [ProductController::class, 'deleteImage'])->name('products.images.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
