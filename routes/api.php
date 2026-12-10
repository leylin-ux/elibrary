<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CirculationController;
use App\Http\Controllers\Api\NotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| E-Library REST API Routes for Android Mobile Application
|--------------------------------------------------------------------------
| Base URL in Android ApiClient: http://<server-ip>:8000/api/
*/

// Books & Catalog
Route::get('/books', [BookController::class, 'index'])->name('api.books.index');
Route::get('/books/search', [BookController::class, 'search'])->name('api.books.search');
Route::get('/books/recommended', [BookController::class, 'recommended'])->name('api.books.recommended');
Route::get('/books/{id}', [BookController::class, 'show'])->name('api.books.show');
Route::post('/books/{id}/read', [BookController::class, 'recordRead'])->name('api.books.read');
Route::post('/books/{id}/download', [BookController::class, 'recordDownload'])->name('api.books.download');

// Book Reservation (Patron self-service)
Route::post('/books/{id}/reserve', [CirculationController::class, 'reserve'])->name('api.books.reserve');

// Patron Circulation & Borrows
Route::get('/user/dashboard', [CirculationController::class, 'dashboard'])->name('api.user.dashboard');
Route::get('/user/loans', [CirculationController::class, 'loans'])->name('api.user.loans');
Route::get('/user/borrows', [CirculationController::class, 'borrows'])->name('api.user.borrows');
Route::get('/user/reservations', [CirculationController::class, 'reservations'])->name('api.user.reservations');
Route::post('/user/reservations/{id}/cancel', [CirculationController::class, 'cancelReservation'])->name('api.user.reservations.cancel');
Route::get('/user/saved-books', [CirculationController::class, 'savedBooks'])->name('api.user.saved-books');
Route::post('/user/saved-books/toggle', [CirculationController::class, 'toggleSavedBook'])->name('api.user.saved-books.toggle');
Route::get('/user/history', [CirculationController::class, 'readingHistory'])->name('api.user.history');

// Notifications
Route::get('/notifications', [NotificationController::class, 'index'])->name('api.notifications.index');
Route::post('/notifications/mark-read', [NotificationController::class, 'markAllRead'])->name('api.notifications.mark-read');

// Authentication & Profile
Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/auth/login', [AuthController::class, 'login']);

Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/auth/register', [AuthController::class, 'register']);

Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('api.password.forgot');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('api.password.reset');

Route::post('/updateProfile', [AuthController::class, 'updateProfile'])->name('api.updateProfile');
Route::post('/profile', [AuthController::class, 'updateProfile'])->name('api.profile.update');
Route::get('/profile', [AuthController::class, 'profile'])->name('api.profile.get');
Route::post('/changePassword', [AuthController::class, 'changePassword'])->name('api.changePassword');
Route::post('/settings/preferences', [AuthController::class, 'updatePreferences'])->name('api.settings.preferences');
Route::post('/user/preferences', [AuthController::class, 'updatePreferences']);

// Version 1 (v1) Group Aliases for Forward Compatibility
Route::prefix('v1')->group(function () {
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/search', [BookController::class, 'search']);
    Route::get('/books/recommended', [BookController::class, 'recommended']);
    Route::get('/books/{id}', [BookController::class, 'show']);
    Route::post('/books/{id}/read', [BookController::class, 'recordRead']);
    Route::post('/books/{id}/download', [BookController::class, 'recordDownload']);
    Route::post('/books/{id}/reserve', [CirculationController::class, 'reserve']);
    Route::get('/user/dashboard', [CirculationController::class, 'dashboard']);
    Route::get('/user/loans', [CirculationController::class, 'loans']);
    Route::get('/user/borrows', [CirculationController::class, 'borrows']);
    Route::get('/user/reservations', [CirculationController::class, 'reservations']);
    Route::post('/user/reservations/{id}/cancel', [CirculationController::class, 'cancelReservation']);
    Route::get('/user/saved-books', [CirculationController::class, 'savedBooks']);
    Route::post('/user/saved-books/toggle', [CirculationController::class, 'toggleSavedBook']);
    Route::get('/user/history', [CirculationController::class, 'readingHistory']);
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAllRead']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
    Route::post('/updateProfile', [AuthController::class, 'updateProfile']);
    Route::post('/profile', [AuthController::class, 'updateProfile']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/changePassword', [AuthController::class, 'changePassword']);
    Route::post('/settings/preferences', [AuthController::class, 'updatePreferences']);
    Route::post('/user/preferences', [AuthController::class, 'updatePreferences']);
});
