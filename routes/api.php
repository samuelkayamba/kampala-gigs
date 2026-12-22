<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FlutterwaveWebhookController;
use App\Http\Controllers\Api\ListingApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ApplicationApiController;
use App\Http\Controllers\Api\EmployerApplicationApiController;
use App\Http\Controllers\Api\AdminListingApiController;




Route::post('/flutterwave/webhook', [
    FlutterwaveWebhookController::class,
    'handle'
])->name('flutterwave.webhook');

// PUBLIC LISTINGS

Route::get('/listings', [ListingApiController::class, 'index']);

Route::get('/listings/{id}', [ListingApiController::class, 'show']);

// AUTHENTICATION

Route::post('/register', [AuthApiController::class, 'register'])->middleware('throttle:5,1');

Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:5,1');

// PROTECTED ROUTES

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (\Illuminate\Http\Request $request) {
        return response()->json([
            'data' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'role' => $request->user()->role,
            ],
        ]);
    });

    Route::post('/logout', [AuthApiController::class, 'logout']);

    // JOB SEEKER

    Route::middleware('role:job_seeker')->group(function () {
        Route::get(
            '/applications',
            [ApplicationApiController::class, 'index']
        );

        Route::post(
            '/applications',
            [ApplicationApiController::class, 'store']
        );

        Route::get(
            '/applications/{id}',
            [ApplicationApiController::class, 'show']
        );
    });

    // EMPLOYER

    Route::middleware('role:employer')->prefix('employer')->group(function () {
        Route::get(
            '/applications',
            [EmployerApplicationApiController::class, 'index']
        );

        Route::get(
            '/applications/{id}',
            [EmployerApplicationApiController::class, 'show']
        );

        Route::patch(
            '/applications/{id}/status',
            [EmployerApplicationApiController::class, 'updateStatus']
        );
    });

    // ADMIN

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get(
            '/listings/pending',
            [AdminListingApiController::class, 'pending']
        );

        Route::patch(
            '/listings/{id}/approve',
            [AdminListingApiController::class, 'approve']
        );

        Route::patch(
            '/listings/{id}/reject',
            [AdminListingApiController::class, 'reject']
        );
    });
});