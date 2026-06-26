<?php

use App\Http\Controllers\GroupController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Unread counts API
    Route::get('/dashboard/unread-counts', [GroupController::class, 'unreadCounts'])->name('dashboard.unread-counts');

    // Group Routes
    Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/join', [GroupController::class, 'joinForm'])->name('groups.joinForm');
    Route::post('/groups/join', [GroupController::class, 'join'])->name('groups.join');
    Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
    Route::post('/groups/{group}/archive', [GroupController::class, 'archive'])->name('groups.archive');
    Route::get('/groups/{group}/archived', [GroupController::class, 'showArchived'])->name('groups.archived.show');
    Route::delete('/groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');

    // Task Routes
    Route::get('/groups/{group}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/groups/{group}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/tasks/{task}/acc/{userId}', [TaskController::class, 'acc'])->name('tasks.acc');
    Route::post('/tasks/{task}/tolak/{userId}', [TaskController::class, 'tolak'])->name('tasks.tolak');
    Route::get('/tasks/{task}/download/{userId}', [TaskController::class, 'download'])->name('tasks.download');

    // Message Routes
    Route::get('/groups/{group}/messages', [MessageController::class, 'fetch'])->name('messages.fetch');
    Route::post('/groups/{group}/messages', [MessageController::class, 'store'])->name('messages.store');
});

require __DIR__.'/auth.php';