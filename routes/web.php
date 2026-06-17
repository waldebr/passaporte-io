<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganizerEventController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicEventController::class, 'index'])->name('home');
Route::get('/eventos/{event}', [PublicEventController::class, 'show'])->name('events.show');

Route::middleware('guest')->group(function () {
    Route::get('/cadastro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/cadastro', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'participant'])->group(function () {
    Route::get('/minhas-inscricoes', [SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('/eventos/{event}/inscrever', [SubscriptionController::class, 'store'])->name('subscriptions.store');
    Route::delete('/eventos/{event}/cancelar-inscricao', [SubscriptionController::class, 'destroy'])->name('subscriptions.destroy');
});

Route::prefix('admin')->name('organizer.')->middleware(['auth', 'organizer'])->group(function () {
    Route::get('/eventos', [OrganizerEventController::class, 'index'])->name('events.index');
    Route::get('/eventos/criar', [OrganizerEventController::class, 'create'])->name('events.create');
    Route::post('/eventos', [OrganizerEventController::class, 'store'])->name('events.store');
    Route::get('/eventos/{event}/editar', [OrganizerEventController::class, 'edit'])->name('events.edit');
    Route::put('/eventos/{event}', [OrganizerEventController::class, 'update'])->name('events.update');
    Route::delete('/eventos/{event}', [OrganizerEventController::class, 'destroy'])->name('events.destroy');
});
