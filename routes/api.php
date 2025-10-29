<?php

use App\Http\Controllers\V1\AuthController;
use App\Http\Controllers\V1\UserProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::prefix('auth')->group(function () {

        // Registro y login
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);

        // Recuperar / resetear contraseña
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);

        // Protegidos por JWT
        Route::middleware('jwt.auth')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::post('/refresh', [AuthController::class, 'refresh']);
        });

    });

    Route::middleware('jwt.auth')->group(function () {
        Route::get('/profile', [UserProfileController::class, 'show']);
        Route::put('/profile', [UserProfileController::class, 'update']);
        Route::post('/profile/picture', [UserProfileController::class, 'uploadPicture']);
    });

    Route::get('/users/{id}', [UserProfileController::class, 'showPublic']);

    Route::middleware('jwt.auth:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index']);
    });

});
