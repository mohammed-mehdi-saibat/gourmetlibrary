<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\StatsController;

// Public Access 
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes 
Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin Only
    Route::middleware('admin')->group(function () {
        // Category Management
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
        
        // Book Management
        Route::post('/books', [BookController::class, 'store']);
        Route::delete('/books/{book}', [BookController::class, 'destroy']);

        // Statistiques
        Route::get('/stats', [StatsController::class, 'index']);
    });

    // General Auth Access (Admin and Gourmand)
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{book}', [BookController::class, 'show']);

    // Borrow a book
    Route::patch('/books/{book}/borrow', [BookController::class, 'borrow']);
});