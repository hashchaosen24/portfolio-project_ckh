<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class)->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
    });

Route::middleware(['auth'])->group(function () {
    Route::post('invitations/{invitation}/accept', [TeamInvitationController::class, 'accept'])
        ->name('invitations.accept');

    Route::delete('invitations/{invitation}', [TeamInvitationController::class, 'decline'])
        ->name('invitations.decline');
});

Route::middleware(['auth', 'owner'])->group(function () {
    Route::resource('projects', ProjectController::class)
        ->except(['create', 'show', 'edit']);

    Route::get('/inbox', [ContactMessageController::class, 'index'])
        ->name('contact.inbox');

    Route::patch('/inbox/{contact_message}/read', [ContactMessageController::class, 'markAsRead'])
        ->name('contact.messages.read');
});

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->name('contact.store');

require __DIR__.'/settings.php';
