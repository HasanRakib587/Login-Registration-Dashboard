<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'login']);
Route::post('/login-to-dashboard', [AuthController::class, 'loginToDashboard']);

Route::get('/', [AuthController::class, 'registrationPage']);
Route::get('/registration', [AuthController::class, 'registrationPage']);

Route::post('/register', [AuthController::class, 'register']);

Route::middleware('user-cookie')->group(function(){

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'dashboard']);
});

