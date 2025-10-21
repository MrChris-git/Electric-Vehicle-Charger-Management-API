<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EvChargerController;

Route::get('/', [EvChargerController::class, 'index']);

Route::prefix('evchargers')->group(function () {
    Route::get('/', [EvChargerController::class, 'index']);
    Route::post('/', [EvChargerController::class, 'store']);
    Route::get('/districts', [EvChargerController::class, 'getDistricts']);
    Route::get('/locations', [EvChargerController::class, 'getLocations']);
    Route::get('/search/address/{address}', [EvChargerController::class, 'searchByAddress']);
    Route::get('/search/district/{district}', [EvChargerController::class, 'searchByDistrict']);
    Route::get('/search/location/{location}', [EvChargerController::class, 'searchByLocation']);
    Route::get('/search/full-address/{fullAddress}', [EvChargerController::class, 'searchByFullAddress']);
    Route::get('/search/radius/{latitude}/{longitude}/{radius}', [EvChargerController::class, 'searchByRadius']);
    Route::get('/{id}', [EvChargerController::class, 'show']);
    Route::put('/{id}', [EvChargerController::class, 'update']);
    Route::delete('/{id}', [EvChargerController::class, 'destroy']);
});

Route::prefix('login')->group(function () {
    Route::post('/', function () {
        try {
            return response()->json(['message' => 'Login successful', 'status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Login failed: ' . $e->getMessage()], 500);
        }
    });
});