<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    HomestayController,
    ReservationController,
    TariffController,
    PaymentController,
    QualityController,
    UserController
};
use App\Models\Homestay;
use App\Http\Controllers\OfflineSyncController;
use App\Http\Controllers\PilotMetricController;

Route::get('/', fn() => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login')
);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/offline/bootstrap', [OfflineSyncController::class, 'bootstrap'])
        ->name('offline.bootstrap')
        ->middleware('role:admin,owner,assistant,agent');

    Route::post('/offline/sync', [OfflineSyncController::class, 'sync'])
        ->name('offline.sync')
        ->middleware('role:admin,owner,assistant,agent');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('homestays', HomestayController::class)
        ->except(['show'])
        ->middleware('role:admin,owner,assistant');

    Route::get('/reservations', [ReservationController::class, 'index'])
        ->name('reservations.index')
        ->middleware('role:admin,owner,assistant,agent,finance');

    Route::get('/reservations/create', [ReservationController::class, 'create'])
        ->name('reservations.create')
        ->middleware('role:admin,owner,assistant,agent');

    Route::post('/reservations', [ReservationController::class, 'store'])
        ->name('reservations.store')
        ->middleware('role:admin,owner,assistant,agent');

    Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])
        ->name('reservations.status')
        ->middleware('role:admin,owner');

    Route::patch('/reservations/{reservation}/visitors', [ReservationController::class, 'updateVisitors'])
        ->name('reservations.visitors')
        ->middleware('role:admin,owner');

    Route::get('/tariffs', [TariffController::class, 'index'])
        ->name('tariffs.index');

    Route::post('/tariffs', [TariffController::class, 'store'])
        ->name('tariffs.store')
        ->middleware('role:admin');

    Route::patch('/tariffs/{tariff}', [TariffController::class, 'update'])
        ->name('tariffs.update')
        ->middleware('role:admin');

    Route::get('/payments', [PaymentController::class, 'index'])
        ->name('payments.index')
        ->middleware('role:admin,finance,owner');

    Route::post('/payments', [PaymentController::class, 'store'])
        ->name('payments.store')
        ->middleware('role:admin,finance');

    Route::patch('/payments/{payment}', [PaymentController::class, 'verify'])
        ->name('payments.verify')
        ->middleware('role:admin,finance');

    Route::get('/quality', [QualityController::class, 'index'])
        ->name('quality.index')
        ->middleware('role:admin,quality');

    Route::post('/quality', [QualityController::class, 'store'])
        ->name('quality.store')
        ->middleware('role:admin,quality');

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index')
        ->middleware('role:admin');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store')
        ->middleware('role:admin');

    Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])
        ->name('users.toggle')
        ->middleware('role:admin');

    Route::get('/metrics', [PilotMetricController::class, 'index'])
        ->name('metrics.index')
        ->middleware('role:admin');

    Route::post('/metrics', [PilotMetricController::class, 'store'])
        ->name('metrics.store')
        ->middleware('role:admin');

    Route::get('/audit', fn() => view('audit.index', [
        'items' => \App\Models\AuditLog::latest('created_at')->paginate(15)
    ]))
        ->name('audit.index')
        ->middleware('role:admin,finance');
});

Route::get('/verifikasi/reservasi/{token}', function ($token) {
    $reservation = \App\Models\Reservation::with('homestay')
        ->where('qr_token', $token)
        ->firstOrFail();

    return view('public.verify-reservation', compact('reservation'));
})->name('reservations.verify');

Route::get('/verifikasi/homestay/{token}', function ($token) {
    $home = Homestay::where('qr_token', $token)
        ->where('status', 'active')
        ->firstOrFail();

    return view('public.verify-homestay', compact('home'));
})->name('homestays.verify');
