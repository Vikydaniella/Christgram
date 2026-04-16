<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\FeedController;
use App\Http\Controllers\Web\PostController;
use App\Http\Controllers\Web\AnnouncementController;
use App\Http\Controllers\Web\ModerationController;
use App\Http\Controllers\Web\ChurchController;
use App\Http\Controllers\Web\ProfileController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Feed (Home)
    Route::get('/', [FeedController::class, 'index'])->name('home');
    
    // Posts
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');
    Route::post('/posts/{post}/comment', [PostController::class, 'comment'])->name('posts.comment');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Admin routes
    Route::middleware('admin')->group(function () {
        
        // Announcements
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
        
        // Moderation
        Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.flagged');
        Route::post('/moderation/{post}/approve', [ModerationController::class, 'approve'])->name('moderation.approve');
        Route::delete('/moderation/{post}/reject', [ModerationController::class, 'reject'])->name('moderation.reject');
        
    });
    
    // Super Admin routes
    Route::middleware('super_admin')->group(function () {
        Route::get('/churches/create', [ChurchController::class, 'create'])->name('churches.create');
        Route::post('/churches', [ChurchController::class, 'store'])->name('churches.store');
    });
    
});