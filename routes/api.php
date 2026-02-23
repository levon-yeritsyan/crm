<?php

use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {
    // Rate limited: 1 per day per email/phone (enforced in service)
    Route::post('/tickets', [TicketController::class, 'store'])->name('api.tickets.store');
    Route::get('/tickets/statistics', [TicketController::class, 'statistics'])->name('api.tickets.statistics');
});
