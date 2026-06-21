<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisasterPointController;
use App\Http\Controllers\EvacuationRouteController;
use App\Http\Controllers\AffectedAreaController;
use Illuminate\Support\Facades\Route;

// ── Root: redirect ke dashboard jika sudah login, ke login jika belum
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// ── Dashboard — butuh login
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// ── Peta
Route::get('/map', function () {
    return view('map');
})->middleware(['auth'])->name('map');

// ── CRUD Titik Bencana
Route::resource('disaster-points', DisasterPointController::class)
    ->middleware(['auth']);

// ── CRUD Jalur Evakuasi
Route::resource('evacuation-routes', EvacuationRouteController::class)
    ->middleware(['auth']);

// ── CRUD Area Terdampak
Route::resource('affected-areas', AffectedAreaController::class)
    ->middleware(['auth']);

// ── Profile (dari Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
         ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
         ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
         ->name('profile.destroy');
});

// ── API Routes internal (GeoJSON)
Route::prefix('api/v1')->group(function () {
    Route::get('/disaster-points',  [\App\Http\Controllers\API\DisasterPointApiController::class,  'geojson']);
    Route::get('/evacuation-routes',[\App\Http\Controllers\API\EvacuationRouteApiController::class,'geojson']);
    Route::get('/affected-areas',   [\App\Http\Controllers\API\AffectedAreaApiController::class,   'geojson']);
    Route::get('/choropleth',       [\App\Http\Controllers\API\ChoroplethApiController::class,     'geojson']);
    Route::get('/heatmap',          [\App\Http\Controllers\API\HeatmapApiController::class,        'data']);
});

require __DIR__.'/auth.php';
