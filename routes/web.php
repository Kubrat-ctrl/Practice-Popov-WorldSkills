<?php
use App\Http\Controllers\Admin\{AuthController, ChannelController, EventController, ReportController, RoomController, SessionController, TicketController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth:organizer', 'nocache'])->group(function () {
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [EventController::class, 'show'])->whereNumber('event')->name('events.show');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->whereNumber('event')->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->whereNumber('event')->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->whereNumber('event')->name('events.destroy');

    Route::get('/events/{event}/tickets/create', [TicketController::class, 'create'])->whereNumber('event')->name('tickets.create');
    Route::post('/events/{event}/tickets', [TicketController::class, 'store'])->whereNumber('event')->name('tickets.store');
    Route::delete('/events/{event}/tickets/{ticket}', [TicketController::class, 'destroy'])->whereNumber(['event', 'ticket'])->name('tickets.destroy');

    Route::get('/events/{event}/channels/create', [ChannelController::class, 'create'])->whereNumber('event')->name('channels.create');
    Route::post('/events/{event}/channels', [ChannelController::class, 'store'])->whereNumber('event')->name('channels.store');

    Route::get('/events/{event}/rooms/create', [RoomController::class, 'create'])->whereNumber('event')->name('rooms.create');
    Route::post('/events/{event}/rooms', [RoomController::class, 'store'])->whereNumber('event')->name('rooms.store');

    Route::get('/events/{event}/sessions/create', [SessionController::class, 'create'])->whereNumber('event')->name('sessions.create');
    Route::post('/events/{event}/sessions', [SessionController::class, 'store'])->whereNumber('event')->name('sessions.store');
    Route::get('/events/{event}/sessions/{session}/edit', [SessionController::class, 'edit'])->whereNumber(['event', 'session'])->name('sessions.edit');
    Route::put('/events/{event}/sessions/{session}', [SessionController::class, 'update'])->whereNumber(['event', 'session'])->name('sessions.update');

    Route::get('/events/{event}/reports/capacity', [ReportController::class, 'capacity'])->whereNumber('event')->name('reports.capacity');
});