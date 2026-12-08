<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\ExceptionController;
use App\Http\Controllers\Api\GeocodeController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\ShipmentAiController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::middleware('api.token')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/geocode', GeocodeController::class)->middleware('throttle:30,1');

    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::post('/shipments', [ShipmentController::class, 'store']);
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show']);
    Route::put('/shipments/{shipment}', [ShipmentController::class, 'update']);
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy']);
    Route::get('/shipments/{shipment}/tracking', [ShipmentController::class, 'tracking']);
    Route::post('/shipments/{shipment}/transition', [ShipmentController::class, 'transition']);
    Route::post('/shipments/{shipment}/ai-briefing', [ShipmentAiController::class, 'briefing'])->middleware('throttle:20,1');
    Route::post('/shipments/{shipment}/ai-follow-up', [ShipmentAiController::class, 'followUp'])->middleware('throttle:20,1');

    Route::apiResource('carriers', CarrierController::class)->names([
        'index' => 'api.carriers.index',
        'store' => 'api.carriers.store',
        'show' => 'api.carriers.show',
        'update' => 'api.carriers.update',
        'destroy' => 'api.carriers.destroy',
    ]);
    Route::apiResource('locations', LocationController::class)->names([
        'index' => 'api.locations.index',
        'store' => 'api.locations.store',
        'show' => 'api.locations.show',
        'update' => 'api.locations.update',
        'destroy' => 'api.locations.destroy',
    ]);
    Route::get('/exceptions', [ExceptionController::class, 'index']);
    Route::post('/exceptions', [ExceptionController::class, 'store']);
    Route::get('/exceptions/{exception}', [ExceptionController::class, 'show']);
    Route::put('/exceptions/{exception}', [ExceptionController::class, 'update']);
    Route::delete('/exceptions/{exception}', [ExceptionController::class, 'destroy']);
    Route::post('/exceptions/{exception}/resolve', [ExceptionController::class, 'resolve']);
});
