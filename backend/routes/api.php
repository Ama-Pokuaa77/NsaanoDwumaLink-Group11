<?php

use App\Http\Controllers\{AuthController, ArtisanController, ServiceController, BookingController, ReviewController, AdminController};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::get('/artisans', [ArtisanController::class, 'index']);
Route::get('/artisans/{artisan}', [ArtisanController::class, 'show']);
Route::get('/services', [ServiceController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
  Route::post('/auth/logout', [AuthController::class, 'logout']);
  Route::get('/me', [AuthController::class, 'me']);
  Route::put('/artisan/profile', [ArtisanController::class, 'update'])->middleware('role:artisan');
  Route::post('/services', [ServiceController::class, 'store'])->middleware('role:artisan');
  Route::prefix('services')->group(function () {
    Route::put('/{service}', [ServiceController::class, 'update'])->middleware('role:artisan');
    Route::delete('/{service}', [ServiceController::class, 'destroy'])->middleware('role:artisan');
  });
  Route::prefix('bookings')->group(function () {
    Route::get('/', [BookingController::class, 'index']);
    Route::post('/', [BookingController::class, 'store'])->middleware('role:customer');
    Route::post('/{booking}/respond', [BookingController::class, 'respond'])->middleware('role:artisan');
    Route::post('/{booking}/cancel', [BookingController::class, 'cancel'])->middleware('role:customer');
    Route::post('/{booking}/complete', [BookingController::class, 'complete'])->middleware('role:artisan');
    Route::post('/{booking}/reviews', [ReviewController::class, 'store'])->middleware('role:customer');
  });
  Route::middleware('role:admin')->prefix('admin')->group(function () {
    Route::get('/users', [AdminController::class, 'users']);
    Route::post('/users/{user}/verify-artisan', [AdminController::class, 'verify']);
    Route::patch('/reviews/{review}/visibility', [AdminController::class, 'reviewVisibility']);
  });
});
