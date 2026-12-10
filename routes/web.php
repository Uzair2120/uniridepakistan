<?php

use App\Http\Controllers\Admin\AdminCityController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminRideController;
use App\Http\Controllers\Admin\AdminUniversityController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;

Route::get('/', LandingController::class)->name('home');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('pages.how-it-works');
Route::get('/safety', [PageController::class, 'safety'])->name('pages.safety');
Route::get('/campuses', [PageController::class, 'campuses'])->name('pages.campuses');
Route::get('/about', [PageController::class, 'about'])->name('pages.about');

Route::get('/cities/{city}/universities', [CityController::class, 'universities'])
    ->middleware('throttle:city-universities')
    ->name('cities.universities');

// Enforce rate limits on Fortify registration and password reset POST endpoints.
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware(['guest:'.config('fortify.guard'), 'throttle:register'])
    ->name('register.store');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware(['guest:'.config('fortify.guard'), 'throttle:password-reset'])
    ->name('password.email');

Route::middleware(['auth', 'verified', 'not_blocked'])->group(function (): void {
    Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
    Route::get('/rides', [RideController::class, 'index'])->name('rides.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/users/{user}', [ProfileController::class, 'show'])->name('users.show');

    Route::middleware('student')->group(function (): void {
        Route::get('/rides/create', [RideController::class, 'create'])->name('rides.create');
        Route::post('/rides', [RideController::class, 'store'])->name('rides.store');
        Route::post('/rides/bulk-cancel', [RideController::class, 'bulkCancel'])->name('rides.bulk-cancel');
        Route::get('/rides/{ride}/edit', [RideController::class, 'edit'])->name('rides.edit');
        Route::put('/rides/{ride}', [RideController::class, 'update'])->name('rides.update');
        Route::post('/rides/{ride}/days', [RideController::class, 'addDay'])->name('rides.days.store');
        Route::post('/rides/{ride}/cancel', [RideController::class, 'cancel'])->name('rides.cancel');
        Route::post('/rides/{ride}/cancel-series', [RideController::class, 'cancelSeries'])->name('rides.cancel-series');
        Route::post('/rides/{ride}/complete', [RideController::class, 'complete'])->name('rides.complete');
        Route::get('/my-rides', [RideController::class, 'mine'])->name('rides.mine');

        Route::post('/rides/{ride}/bookings', [BookingController::class, 'store'])
            ->middleware('throttle:booking')
            ->name('bookings.store');
        Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.mine');
        Route::post('/bookings/{booking}/accept', [BookingController::class, 'accept'])->name('bookings.accept');
        Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
        Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

        Route::get('/rides/{ride}/chat', [ChatController::class, 'show'])->name('rides.chat');
        Route::post('/rides/{ride}/chat', [ChatController::class, 'store'])
            ->middleware('throttle:chat')
            ->name('rides.chat.store');
        Route::get('/rides/{ride}/chat/messages', [ChatController::class, 'messages'])->name('rides.chat.messages');

        Route::post('/rides/{ride}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

        Route::post('/users/{user}/reports', [ReportController::class, 'store'])
            ->middleware('throttle:report')
            ->name('reports.store');
    });

    // Placed after /rides/create so 'create' is never captured as a {ride} route parameter.
    Route::get('/rides/{ride}', [RideController::class, 'show'])->name('rides.show');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/block', [AdminUserController::class, 'block'])->name('users.block');
        Route::post('/users/{user}/unblock', [AdminUserController::class, 'unblock'])->name('users.unblock');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::resource('cities', AdminCityController::class)->except(['show']);
        Route::resource('universities', AdminUniversityController::class)->except(['show']);

        Route::get('/rides', [AdminRideController::class, 'index'])->name('rides.index');
        Route::post('/rides/bulk-cancel', [AdminRideController::class, 'bulkCancel'])->name('rides.bulk-cancel');
        Route::post('/rides/{ride}/cancel', [AdminRideController::class, 'cancel'])->name('rides.cancel');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/{report}/resolve', [AdminReportController::class, 'resolve'])->name('reports.resolve');
    });
});
