<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\Stripe\StripeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// Auth
Route::post('/v1/auth/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/v1/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/v1/auth/logout', [AuthController::class, 'logout'])->middleware('auth:api');
Route::post('/v1/auth/refresh', [AuthController::class, 'refreshToken'])->middleware('auth:api');
Route::get('/v1/user/profile', [AuthController::class, 'getProfile'])->middleware('auth:api');

// stripe
Route::post('/v1/stripe/checkout', [StripeController::class, 'createCheckoutSession'])->name('stripe.createCheckoutSession')->middleware(['auth:api', 'throttle:5,1']);
Route::get('/v1/stripe/success', [StripeController::class, 'success'])->name('stripe.success')->middleware(['auth:api', 'throttle:5,1']);
Route::get('/v1/stripe/cancel', [StripeController::class, 'cancel'])->name('stripe.cancel')->middleware(['auth:api', 'throttle:5,1']);

// orders
Route::get('/v1/orders', [OrderController::class, 'index'])->middleware('auth:api');
Route::get('/v1/orders/{id}', [OrderController::class, 'show'])->middleware('auth:api');
Route::post('/v1/orders', [OrderController::class, 'create'])->middleware('auth:api');
Route::delete('/v1/orders/{id}', [OrderController::class, 'destroy'])->middleware('auth:api');