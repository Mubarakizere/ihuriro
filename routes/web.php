<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminProviderController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Provider\ProviderAuthController;
use App\Http\Controllers\Provider\ProviderBookingController;
use App\Http\Controllers\Provider\ProviderDashboardController;
use App\Http\Controllers\Provider\ProviderProfileController;
use App\Http\Controllers\Provider\ProviderServiceController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Salons / Providers
Route::get('/salons', [ProviderController::class, 'index'])->name('providers.index');
Route::get('/salons/{slug}', [ProviderController::class, 'show'])->name('providers.show');

// Services
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Booking
Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
Route::get('/api/available-slots', [BookingController::class, 'getAvailableSlots'])->name('booking.slots');
Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.my-bookings');
Route::patch('/my-bookings/{booking}/cancel', [BookingController::class, 'cancelClientBooking'])->name('booking.cancel');

// Client / Public Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Auth
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [DashboardController::class, 'globalSearch'])->name('search');
    Route::resource('providers', AdminProviderController::class)->except(['show']);
    Route::patch('providers/{provider}/toggle-active', [AdminProviderController::class, 'toggleActive'])->name('providers.toggle-active');
    Route::resource('services', AdminServiceController::class);
    Route::patch('services/{service}/toggle-active', [AdminServiceController::class, 'toggleActive'])->name('services.toggle-active');
    Route::post('services/copy-from-provider', [AdminServiceController::class, 'copyFromProvider'])->name('services.copy');
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::patch('users/{user}/toggle-access', [AdminUserController::class, 'toggleAccess'])->name('users.toggle-access');
});

// Provider Auth
Route::get('/provider/login', [ProviderAuthController::class, 'showLoginForm'])->name('provider.login');
Route::post('/provider/login', [ProviderAuthController::class, 'login'])->name('provider.login.submit');
Route::post('/provider/logout', [ProviderAuthController::class, 'logout'])->name('provider.logout');

// Provider Protected Routes
Route::middleware(['provider'])->prefix('provider')->name('provider.')->group(function () {
    Route::get('/', [ProviderDashboardController::class, 'index'])->name('dashboard');
    Route::resource('services', ProviderServiceController::class)->except(['show']);
    Route::patch('services/{service}/toggle-active', [ProviderServiceController::class, 'toggleActive'])->name('services.toggle-active');
    Route::get('bookings', [ProviderBookingController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}/status', [ProviderBookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::get('profile', [ProviderProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProviderProfileController::class, 'update'])->name('profile.update');
});

// Protected Auto-Deploy Migration Webhook
Route::post('/deploy/migrate', function (Request $request) {
    $expected = (string) config('app.deploy_token');
    $provided = (string) $request->header('X-Deploy-Token');

    if ($expected === '' || !hash_equals($expected, $provided)) {
        abort(403, 'Unauthorized deploy token.');
    }

    Artisan::call('migrate', ['--force' => true]);
    $migrateOutput = Artisan::output();

    Artisan::call('optimize:clear');

    return response()->json([
        'success' => true,
        'migrate' => trim($migrateOutput),
    ]);
})->withoutMiddleware([VerifyCsrfToken::class]);
