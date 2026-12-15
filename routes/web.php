<?php

declare(strict_types=1);

use App\Http\Controllers\LocaleRedirectController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RfqController;
use Illuminate\Support\Facades\Route;

Route::get('/', LocaleRedirectController::class)->name('root.redirect');

Route::prefix('id')->middleware('locale')->name('id.')->group(function (): void {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
    Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
    Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/kualitas-dan-ekspor', [PageController::class, 'quality'])->name('quality');
    Route::get('/minta-penawaran', [RfqController::class, 'create'])->name('rfq.create');
    Route::get('/kebijakan-privasi', [PageController::class, 'privacy'])->name('legal.privacy');
    Route::get('/syarat-ketentuan', [PageController::class, 'terms'])->name('legal.terms');
});

Route::prefix('en')->middleware('locale')->name('en.')->group(function (): void {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/about-us', [PageController::class, 'about'])->name('about');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/quality-and-export', [PageController::class, 'quality'])->name('quality');
    Route::get('/request-quotation', [RfqController::class, 'create'])->name('rfq.create');
    Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('legal.privacy');
    Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('legal.terms');
});
