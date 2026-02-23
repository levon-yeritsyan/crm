<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Widget\WidgetController;
use Illuminate\Support\Facades\Route;

// Default Laravel login route — redirect to admin login
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

// Widget route — accessible without auth for iframe embedding
Route::get('/widget', [WidgetController::class, 'index'])->name('widget');
Route::get('/feedback-widget', [WidgetController::class, 'index'])->name('feedback-widget');

// Admin auth
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware(['auth', 'role:manager|admin'])->group(function () {
        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{id}', [AdminTicketController::class, 'show'])->name('tickets.show');
        Route::patch('/tickets/{id}/status', [AdminTicketController::class, 'updateStatus'])->name('tickets.status');
    });
});
