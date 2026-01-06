<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\MitigationController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SosController;
use App\Http\Controllers\WeatherController;

// =====================
// API ROUTES - MOBILE APP
// =====================

// Public routes (no auth required)
Route::post('/register', [AuthController::class, 'apiRegister']);
Route::post('/login', [AuthController::class, 'apiLogin']);

// Protected routes (require token)
Route::middleware('auth:sanctum')->group(function () {
    
    // AUTH
    Route::post('/logout', [AuthController::class, 'apiLogout']);
    
    // PROFILE
    Route::get('/profile', [ProfileController::class, 'apiShow']);
    Route::post('/profile/setup', [ProfileController::class, 'apiSetup']);
    Route::post('/profile/edit', [ProfileController::class, 'apiUpdate']);
    Route::post('/profile/password', [ProfileController::class, 'apiUpdatePassword']);
    
    // NEWS (Berita)
    Route::get('/berita', [NewsController::class, 'apiIndex']);
    Route::get('/berita/{id}', [NewsController::class, 'apiShow']);
    Route::post('/berita', [NewsController::class, 'apiStore']);
    
    // MITIGASI (Materi Edukasi)
    Route::get('/mitigasi', [MitigationController::class, 'apiIndex']);
    Route::get('/mitigasi/{id}', [MitigationController::class, 'apiShow']);
    
    // SAFE LOCATIONS (Lokasi Aman)
    Route::get('/safe-locations', [LocationController::class, 'apiSafeLocations']);
    
    // WEATHER (Cuaca)
    Route::get('/weather', [WeatherController::class, 'apiGetWeather']);
    
    // SOS EMERGENCY
    Route::post('/sos', [SosController::class, 'apiSend']);
});

