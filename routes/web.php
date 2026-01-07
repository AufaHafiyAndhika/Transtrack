<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Teknisi\DashboardController as TeknisiDashboardController;
use App\Http\Controllers\Teknisi\ProjectController as TeknisiProjectController;
use App\Http\Controllers\Teknisi\ProjectLogController as TeknisiProjectLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Redirect dashboard based on role
Route::get('/dashboard', function () {
    if (auth()->user()->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->hasRole('teknisi')) {
        return redirect()->route('teknisi.dashboard');
    }
    return redirect()->route('login');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chat Routes (accessible by both admin and teknisi)
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/projects', [ChatController::class, 'getProjects'])->name('projects');
        Route::get('/projects/{project}/messages', [ChatController::class, 'getMessages'])->name('messages');
        Route::post('/projects/{project}/send', [ChatController::class, 'sendMessage'])->name('send');
        Route::get('/unread-count', [ChatController::class, 'getUnreadCount'])->name('unread');
    });
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::get('/projects/history', [AdminProjectController::class, 'history'])->name('projects.history');
    Route::post('/projects/{project}/approve', [AdminProjectController::class, 'approve'])->name('projects.approve');
    Route::resource('projects', AdminProjectController::class);

    // Users
    Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::resource('users', AdminUserController::class);
});

// Teknisi Routes
Route::middleware(['auth', 'role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('/dashboard', [TeknisiDashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::get('/projects/active', [TeknisiProjectController::class, 'active'])->name('projects.active');
    Route::get('/projects/history', [TeknisiProjectController::class, 'history'])->name('projects.history');
    Route::get('/projects/{project}', [TeknisiProjectController::class, 'show'])->name('projects.show');

    // Project Logs
    Route::get('/projects/{project}/logs/create', [TeknisiProjectLogController::class, 'create'])->name('logs.create');
    Route::post('/projects/{project}/logs', [TeknisiProjectLogController::class, 'store'])->name('logs.store');
    Route::get('/logs/{log}', [TeknisiProjectLogController::class, 'show'])->name('logs.show');
});

require __DIR__.'/auth.php';
