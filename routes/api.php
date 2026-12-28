<?php

use App\Http\Controllers\Api\SiteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminSiteController;
use App\Http\Controllers\Api\AdminDeliveryController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\ApprovalController;
use App\Http\Controllers\Api\WeightController;

Route::get('/sites', [SiteController::class, 'index']);
Route::get('/sites/{slug}', [SiteController::class, 'show']);
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');
// Every route inside this group needs a logged-in admin
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/ping', fn () => ['ok' => true]);
    Route::get('/sites', [AdminSiteController::class, 'index']);
    Route::patch('/sites/{slug}', [AdminSiteController::class, 'update']);
    Route::get('/deliveries', [AdminDeliveryController::class, 'index']);
    Route::post('/deliveries/{id}/review', [AdminDeliveryController::class, 'review']);
    Route::get('/audit-log', [AuditLogController::class, 'index']);
    Route::get('/approvals', [ApprovalController::class, 'index']);
    Route::post('/approvals/{id}', [ApprovalController::class, 'decide']);
    Route::get('/weights', [WeightController::class, 'show']);
    Route::put('/weights', [WeightController::class, 'update']);
});

