<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::post('/auth/register', [AuthController::class, 'registerCustomer']);
Route::post('/auth/login', [AuthController::class, 'loginCustomer']);
Route::delete('/auth/logout', [AuthController::class, 'logoutCustomer'])->middleware('auth:sanctum');
Route::post('/auth/forget-password', [AuthController::class, 'forgetPassword']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);
