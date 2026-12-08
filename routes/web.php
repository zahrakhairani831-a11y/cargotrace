<?php

use App\Http\Controllers\Api\GeocodeController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScenarioController;
use App\Http\Controllers\ShipmentAiController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Registration is for guests only; existing users can still open the login page to switch roles.
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (Tailored for Admin, Operator, Customer)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments & Tracking (Accessible to all roles, tenant-isolated for Customer)
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create')->middleware('role:admin,operator');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store')->middleware('role:admin,operator');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::post('/shipments/{shipment}/transition', [ShipmentController::class, 'transition'])->name('shipments.transition')->middleware('role:admin,operator');
    Route::post('/shipments/{shipment}/ai-briefing', [ShipmentAiController::class, 'briefing'])->middleware('throttle:20,1')->name('shipments.ai-briefing');
    Route::post('/shipments/{shipment}/ai-follow-up', [ShipmentAiController::class, 'followUp'])->middleware('throttle:20,1')->name('shipments.ai-follow-up');

    // Global Map (Geospatial Fleet Tracking)
    Route::get('/global-map', [TrackingController::class, 'globalMap'])->name('global-map');
    Route::get('/tracking', [TrackingController::class, 'globalMap'])->name('tracking.index');
    Route::get('/map/geocode', GeocodeController::class)->middleware('throttle:30,1')->name('map.geocode');

    // Reports & Analytics
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Exceptions
    Route::get('/exceptions', [ExceptionController::class, 'index'])->name('exceptions.index');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Logistics Ops (Admin & Operator only)
    Route::middleware('role:admin,operator')->group(function () {
        Route::post('/exceptions', [ExceptionController::class, 'store'])->name('exceptions.store');
        Route::patch('/exceptions/{exception}/resolve', [ExceptionController::class, 'resolve'])->name('exceptions.resolve');

        Route::get('/carriers', [CarrierController::class, 'index'])->name('carriers.index');
        Route::post('/carriers', [CarrierController::class, 'store'])->name('carriers.store');

        Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
        Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');

        Route::get('/warehouses', [WarehouseController::class, 'index'])->name('warehouses.index');
    });

    // Governance & Administration (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/scenarios', [ScenarioController::class, 'index'])->name('scenarios.index');
        Route::post('/scenarios', [ScenarioController::class, 'store'])->name('scenarios.store');
        Route::patch('/scenarios/{scenario}', [ScenarioController::class, 'update'])->name('scenarios.update');
        Route::delete('/scenarios/{scenario}', [ScenarioController::class, 'destroy'])->name('scenarios.destroy');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
    });
});
