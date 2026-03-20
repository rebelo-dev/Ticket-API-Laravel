<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CommentController;

// Auth - public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (auth required)
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin only

    Route::middleware('role:admin')->group(function () {

        // User management
        Route::patch('/users/{id}/role', [AuthController::class, 'updateRole']);

        // Ticket management (admin-only delete)
        Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy']);

        // Comment moderation
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
    });


    // User only
    Route::apiResource('tickets', TicketController::class)->except(['destroy']);
    Route::post('/tickets/{ticket}/comments', [CommentController::class, 'store']);
    Route::get('/tickets/{ticket}/comments', [CommentController::class, 'index']);
    Route::get('/comments/{comment}', [CommentController::class, 'show']);
});
