<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::post('/otp/send', [AuthController::class, 'send']);
Route::patch('/otp/verify', [AuthController::class, 'verify']);
