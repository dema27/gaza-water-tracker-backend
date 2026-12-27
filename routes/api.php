<?php

use App\Http\Controllers\Api\SiteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::get('/sites', [SiteController::class, 'index']);
Route::get('/sites/{slug}', [SiteController::class, 'show']);
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');
// Every route inside this group needs a logged-in admin
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/ping', fn () => ['ok' => true]);
});

