<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ChannelController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\TicketController;
use Illuminate\Support\Facades\Route;

Route::middleware('nocache')->group(function () {
    Route::redirect('/', '/events');

    Route::middleware('guest:organizers')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('auth:organizers')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');

        // Every {event} is resolved through the signed-in organizer's own events => foreign events give 404.
        Route::prefix('/events/{event}')->whereNumber('event')->group(function () {
            Route::get('/', [EventController::class, 'show'])->name('events.show');
            Route::get('/edit', [EventController::class, 'edit'])->name('events.edit');
            Route::put('/', [EventController::class, 'update'])->name('events.update');

            Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
            Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

            Route::get('/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
            Route::post('/sessions', [SessionController::class, 'store'])->name('sessions.store');
            Route::get('/sessions/{session}/edit', [SessionController::class, 'edit'])->whereNumber('session')->name('sessions.edit');
            Route::put('/sessions/{session}', [SessionController::class, 'update'])->whereNumber('session')->name('sessions.update');

            Route::get('/channels/create', [ChannelController::class, 'create'])->name('channels.create');
            Route::post('/channels', [ChannelController::class, 'store'])->name('channels.store');

            Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
            Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');

            Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        });
    });
});
