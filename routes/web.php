<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\DashboardController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    // Événements
    Route::get('/events/load-more', [EventController::class, 'loadMore'])
        ->name('events.load-more');
    Route::get('/events', [EventController::class, 'index'])
        ->name('events.index');
    Route::get('/events/{event}', [EventController::class, 'show'])
        ->name('events.show');
    // Inscriptions
    Route::post('/events/{event}/register', [EventController::class, 'register'])
        ->name('events.register');
    Route::delete('/events/{event}/cancel', [EventController::class, 'cancelRegistration'])
        ->name('events.cancel-registration');
    Route::get('/my-registrations', [EventController::class, 'myRegistrations'])
        ->name('my-registrations');
    // Administration
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/events/create', [AdminEventController::class, 'create'])
            ->name('events.create');
        Route::post('/events', [AdminEventController::class, 'store'])
            ->name('events.store');
        Route::get('/events/{event}/edit', [AdminEventController::class, 'edit'])
            ->name('events.edit');
        Route::put('/events/{event}', [AdminEventController::class, 'update'])
            ->name('events.update');
        Route::delete('/events/{event}', [AdminEventController::class, 'destroy'])
            ->name('events.destroy');
    });
});
require __DIR__.'/auth.php';