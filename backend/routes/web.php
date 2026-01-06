<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\MitigationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SosController;

Route::get('/', fn() => redirect()->route('login'));

// =====================
// GUEST ROUTES
// =====================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// =====================
// LOGOUT (AUTH)
// =====================
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// =====================
// AUTH ROUTES
// =====================
Route::middleware('auth')->group(function () {

    // Setup profil dulu
    Route::get('/profile/setup', [ProfileController::class, 'setup'])->name('profile.setup');
    Route::post('/profile/setup', [ProfileController::class, 'storeSetup'])->name('profile.setup.store');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/edit', [ProfileController::class, 'update'])->name('profile.update');

    // Password
    Route::get('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::post('/profile/password', [ProfileController::class, 'passwordUpdate'])->name('profile.password.update');

    // Dashboard router (mengarah ke admin / user)
    Route::get('/dashboard', function () {
        $email = strtolower(auth()->user()->email);

        if (str_ends_with($email, '@mitigasi.plus')) {
            return redirect()->route('dashboard.admin');
        }

        return redirect()->route('dashboard.user');
    })->name('dashboard');

    // Dashboard pages
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('dashboard.user');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.admin');

    // USER - Berita
    Route::get('/berita', [NewsController::class, 'indexUser'])->name('user.news');
    Route::post('/berita', [NewsController::class, 'storeUser'])->name('user.news.store');

    // Detail berita
    Route::get('/berita/{id}', [NewsController::class, 'show'])->name('news.show');

    // ADMIN - Kelola Berita
    Route::get('/admin/berita', [NewsController::class, 'indexAdmin'])->name('admin.news');
    Route::post('/admin/berita/{id}/approve', [NewsController::class, 'approve'])->name('admin.news.approve');
    Route::post('/admin/berita/{id}/reject', [NewsController::class, 'reject'])->name('admin.news.reject');
    Route::get('/admin/berita/{id}/edit', [NewsController::class, 'edit'])->name('admin.news.edit');
    Route::post('/admin/berita/{id}/edit', [NewsController::class, 'update'])->name('admin.news.update');
    Route::post('/admin/berita/{id}/delete', [NewsController::class, 'destroy'])->name('admin.news.delete');

    // Mitigasi
    Route::get('/mitigasi', [MitigationController::class, 'index'])->name('mitigasi.index');
    Route::get('/mitigasi/{id}', [MitigationController::class, 'show'])->name('mitigasi.show');

    // ADMIN - Mitigasi
    Route::get('/admin/mitigasi/create', [MitigationController::class, 'create'])->name('admin.mitigasi.create');
    Route::post('/admin/mitigasi/create', [MitigationController::class, 'store'])->name('admin.mitigasi.store');
    Route::get('/admin/mitigasi/{id}/edit', [MitigationController::class, 'edit'])->name('admin.mitigasi.edit');
    Route::post('/admin/mitigasi/{id}/edit', [MitigationController::class, 'update'])->name('admin.mitigasi.update');
    Route::post('/admin/mitigasi/{id}/delete', [MitigationController::class, 'destroy'])->name('admin.mitigasi.delete');

    // Lokasi aman (user)
    Route::get('/lokasi-aman', [LocationController::class, 'userIndex'])->name('locations.user');

    // REST API lokasi aman - REMOVED (sudah ada di routes/api.php dengan auth:sanctum)
    // Route::get('/api/safe-locations', [LocationController::class, 'apiSafeLocations'])->name('api.safe-locations');

    // SOS
    Route::post('/sos', [SosController::class, 'send'])->name('sos.send');

    // ADMIN - lokasi aman
    Route::get('/admin/lokasi-aman', [LocationController::class, 'adminIndex'])->name('admin.locations');
    Route::post('/admin/lokasi-aman', [LocationController::class, 'store'])->name('admin.locations.store');
    Route::get('/admin/lokasi-aman/{id}/edit', [LocationController::class, 'edit'])->name('admin.locations.edit');
    Route::post('/admin/lokasi-aman/{id}/edit', [LocationController::class, 'update'])->name('admin.locations.update');
    Route::post('/admin/lokasi-aman/{id}/delete', [LocationController::class, 'destroy'])->name('admin.locations.delete');
});
