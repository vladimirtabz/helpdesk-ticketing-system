<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RequesterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketReplyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to dashboard or login
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Requesters
    Route::prefix('requesters')->name('requesters.')->group(function () {
        Route::get('/', [RequesterController::class, 'index'])->name('index');
        Route::get('/create', [RequesterController::class, 'create'])->name('create');
        Route::post('/', [RequesterController::class, 'store'])->name('store');
        Route::get('/{requester}', [RequesterController::class, 'show'])->name('show');
        Route::get('/{requester}/edit', [RequesterController::class, 'edit'])->name('edit');
        Route::put('/{requester}', [RequesterController::class, 'update'])->name('update');
        Route::delete('/{requester}', [RequesterController::class, 'destroy'])->name('destroy');
    });

    // Tickets
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/create', [TicketController::class, 'create'])->name('create');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{ticket}', [TicketController::class, 'show'])->name('show');
        Route::get('/{ticket}/edit', [TicketController::class, 'edit'])->name('edit');
        Route::put('/{ticket}', [TicketController::class, 'update'])->name('update');
        Route::patch('/{ticket}/status', [TicketController::class, 'updateStatus'])->name('update-status');
        Route::patch('/{ticket}/assign', [TicketController::class, 'assign'])->name('assign');
        Route::delete('/{ticket}', [TicketController::class, 'destroy'])->name('destroy');
    });

    // Ticket Replies
    Route::prefix('ticket-replies')->name('ticket-replies.')->group(function () {
        Route::post('/', [TicketReplyController::class, 'store'])->name('store');
    });

    // Categories
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    // Reports (Admin & Supervisor only)
    Route::prefix('reports')->name('reports.')->middleware('role:admin,supervisor')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export/summary', [ReportController::class, 'exportSummary'])->name('export.summary');
        Route::get('/export/categories', [ReportController::class, 'exportCategories'])->name('export.categories');
        Route::get('/export/agents', [ReportController::class, 'exportAgents'])->name('export.agents');
        Route::get('/export/tickets', [ReportController::class, 'exportTickets'])->name('export.tickets');
    });

    // User Management (Admin only)
    Route::prefix('users')->name('users.')->middleware('role:admin')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});
