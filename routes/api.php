<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\StoryController;
use App\Http\Controllers\Api\StorageSummaryController;
use Illuminate\Support\Facades\Route;

// Public JWT Auth endpoints
Route::prefix('auth')->group(function (): void {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function (): void {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Public catalog & contact endpoints
Route::get('stories', [StoryController::class, 'index']);
Route::get('stories/{story}', [StoryController::class, 'show']);
Route::post('contact', [ContactController::class, 'store']);

// Protected endpoints (memerlukan Authorization: Bearer <JWT>)
Route::middleware('auth:api')->group(function (): void {
    Route::post('profile', [ProfileController::class, 'update']);
    Route::delete('profile/avatar', [ProfileController::class, 'deleteAvatar']);

    Route::get('collection', [CollectionController::class, 'index']);
    Route::post('collection/{story}', [CollectionController::class, 'store']);
    Route::delete('collection/{story}', [CollectionController::class, 'destroy']);

    Route::get('storage/summary', [StorageSummaryController::class, 'index']);

    Route::middleware('role:creator')->group(function (): void {
        Route::post('stories', [StoryController::class, 'store']);
        Route::post('stories/{story}', [StoryController::class, 'update']);
        Route::put('stories/{story}', [StoryController::class, 'update']);
        Route::patch('stories/{story}', [StoryController::class, 'update']);
        Route::delete('stories/{story}', [StoryController::class, 'destroy']);
        Route::get('stories/{story}/attachment', [StoryController::class, 'downloadAttachment']);
    });
});
