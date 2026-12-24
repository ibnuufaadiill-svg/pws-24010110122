<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    // Endpoint baca data wilayah (sesuaikan nama method di controller Anda)
    Route::get('/provinces', [ProvinceController::class, 'index']);
    Route::get('/cities/{city}/districts', [DistrictController::class, 'byCity']);

    // Contoh hak akses operator & admin (sesuaikan alias middleware Anda)
    Route::middleware('role:operator,admin')->group(function () {
        Route::post('/cities', [CityController::class, 'store']);
        Route::put('/cities/{city}', [CityController::class, 'update']);
    });

    // Contoh hak akses khusus admin (termasuk restore soft delete)
    Route::middleware('role:admin')->group(function () {
        Route::post('/provinces', [ProvinceController::class, 'store']);
        Route::post('/cities/{id}/restore', [CityController::class, 'restore']);
    });
});