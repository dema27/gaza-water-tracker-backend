<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

/* Route::get('/', function () {
    return view('welcome');
}); */
// Any other address gets the Vue app; unknown API addresses stay 404
Route::fallback(function () {
    abort_if(request()->is('api/*'), 404);
    return response()->file(public_path('index.html'));
});

// throttle:5,1 = at most 5 tries per minute, to slow down password guessing
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');
