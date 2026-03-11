<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// ═══════════════════════════════════════════════════
// PUBLIC (No Auth)
// ═══════════════════════════════════════════════════

Route::post('/admin/login', [AdminController::class, 'login']);

// Books - Public read
Route::prefix('books')->group(function () {
    Route::get('/featured/bestsellers', [BookController::class, 'bestsellers']);
    Route::get('/featured/winners', [BookController::class, 'winners']);
    Route::get('/featured/new-arrivals', [BookController::class, 'newArrivals']);
    Route::get('/featured/all', [BookController::class, 'featured']);
    Route::get('/promo/new-year', [BookController::class, 'newYearPromo']);
    Route::get('/promo/gifts', [BookController::class, 'giftPicks']);
    Route::get('/', [BookController::class, 'index']);
    
    // Protected: Core anime endpoint - MUST be before /{id}
    Route::get('/core-anime', [BookController::class, 'getCoreAnime'])->middleware('auth.admin');
    
    Route::get('/{id}', [BookController::class, 'show']);
});

// // Anime - Public read (from Go Core)
// Route::get('/anime/{id}', [AnimeController::class, 'show']);
// Route::get('/anime/{id}/episodes', [EpisodeController::class, 'index']);

// ═══════════════════════════════════════════════════
// AUTH REQUIRED (Custom Token)
// ═══════════════════════════════════════════════════

Route::middleware('auth.admin')->group(function () {

    // Admin Auth
    Route::post('/admin/logout', [AdminController::class, 'logout']);
    
    // Admin Management
    Route::get('/admins', [AdminController::class, 'index']);
    Route::post('/admins', [AdminController::class, 'store']);
    Route::put('/admins/{id}', [AdminController::class, 'update']);
    Route::delete('/admins/{id}', [AdminController::class, 'destroy']);
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Books - Admin write
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/core-anime', [BookController::class, 'getCoreAnime']);
    Route::post('/books', [BookController::class, 'store']);
    Route::get('/books/{id}', [BookController::class, 'show']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
    
    // Episodes - Admin write (to Go Core)
    Route::post('/episodes', [EpisodeController::class, 'store']);
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::put('/orders/{order}', [OrderController::class, 'update']); 
    Route::delete('/orders/{order}', [OrderController::class, 'destroy']); 

    Route::post('/books/upload-cover', [BookController::class, 'uploadCover']);
});