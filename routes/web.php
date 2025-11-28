<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\Api\WeatherApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Weather API - accessible for authenticated users (AJAX calls from dashboard)
Route::middleware('auth')->group(function () {
    Route::get('/api/weather/location', [WeatherApiController::class, 'getWeatherByLocation'])->name('api.weather.location');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Farm routes
    Route::resource('farms', FarmController::class);
    
    // Test page for Weather API
    Route::get('/test-weather-api', function() {
        return view('test-weather-api');
    })->name('test.weather.api');
    
    // Weather monitoring
    Route::get('/weather', function() {
        return view('monitoring.weather');
    })->name('weather');
    Route::get('/weather/index', function() {
        return view('monitoring.weather');
    })->name('weather.index');
    
    // Market prices
    Route::get('/market-prices', function() {
        return view('monitoring.market-prices');
    })->name('market-prices');
    Route::get('/market-prices/index', function() {
        return view('monitoring.market-prices');
    })->name('market-prices.index');
    
    // Harvest data
    Route::get('/harvest', function() {
        return view('monitoring.harvest');
    })->name('harvest');
    Route::get('/harvest/index', function() {
        return view('monitoring.harvest');
    })->name('harvest.index');
    
    // Water management
    Route::get('/water-management', function() {
        return view('monitoring.water-management');
    })->name('water-management');
    
    // Fertilizer management
    Route::get('/fertilizer-management', function() {
        return view('monitoring.fertilizer-management');
    })->name('fertilizer-management');
    
    // Chatbot
    Route::get('/chatbot', function() {
        return view('chatbot.index');
    })->name('chatbot');
});

require __DIR__.'/auth.php';
