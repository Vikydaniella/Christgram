<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChurchController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubscriptionController;

Route::prefix('v1')->group(function () {
    
    // Auth routes (public)
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Protected routes
    Route::middleware('auth:api')->group(function () {
        
        // Auth
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // Churches
        Route::post('/churches', [ChurchController::class, 'store'])->middleware('super_admin');
        Route::get('/churches/{id}', [ChurchController::class, 'show']);
        Route::put('/churches/{id}', [ChurchController::class, 'update'])->middleware('admin');
        Route::post('/churches/join', [ChurchController::class, 'join']);
        Route::get('/churches/{id}/members', [ChurchController::class, 'members']);

        // Users
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::put('/users/{id}/role', [UserController::class, 'updateRole'])->middleware('admin');

        // Posts & Feed
        Route::get('/churches/{id}/feed', [PostController::class, 'feed']);
        Route::post('/churches/{id}/posts', [PostController::class, 'store']);
        Route::delete('/posts/{id}', [PostController::class, 'destroy']);

        // Interactions
        Route::post('/posts/{id}/like', [InteractionController::class, 'like']);
        Route::post('/posts/{id}/comment', [InteractionController::class, 'comment']);
        Route::get('/posts/{id}/comments', [InteractionController::class, 'comments']);

        // Announcements
        Route::get('/churches/{id}/announcements', [AnnouncementController::class, 'index']);
        Route::post('/churches/{id}/announcements', [AnnouncementController::class, 'store'])->middleware('admin');
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->middleware('admin');

        // Moderation
        Route::get('/moderation/flagged', [ModerationController::class, 'flagged'])->middleware('admin');
        Route::post('/moderation/{id}/approve', [ModerationController::class, 'approve'])->middleware('admin');
        Route::post('/moderation/{id}/reject', [ModerationController::class, 'reject'])->middleware('admin');

        // Subscriptions
        Route::post('/churches/{id}/subscribe', [SubscriptionController::class, 'subscribe'])->middleware('admin');
        Route::get('/churches/{id}/billing', [SubscriptionController::class, 'billing'])->middleware('admin');
    });
});