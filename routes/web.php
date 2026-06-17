<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceAreaController;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:master|engineer'])
    ->name('admin.dashboard');

Route::middleware(['auth', 'role:master|engineer'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/users', 'admin.users.index')->name('users.index');
    Route::view('/users/create', 'admin.users.create')->name('users.create');
    Route::view('/users/{user}/edit', 'admin.users.edit')->name('users.edit');
    Route::resource('bookings', BookingController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::resource('service-areas', ServiceAreaController::class)->except(['show']);

    Route::get('/contact-messages', [ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('/contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::put('/contact-messages/{contactMessage}/mark-read', [ContactMessageController::class, 'markAsRead'])->name('contact-messages.mark-read');
    Route::put('/contact-messages/{contactMessage}/mark-unread', [ContactMessageController::class, 'markAsUnread'])->name('contact-messages.mark-unread');
    Route::delete('/contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
    Route::post('/contact-messages/bulk-mark-read', [ContactMessageController::class, 'bulkMarkRead'])->name('contact-messages.bulk-mark-read');
    Route::post('/contact-messages/bulk-delete', [ContactMessageController::class, 'bulkDelete'])->name('contact-messages.bulk-delete');
});

require __DIR__ . '/auth.php';
