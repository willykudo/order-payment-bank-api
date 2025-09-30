<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OtpControllerAuth;

Route::post('otp/send', [OtpControllerAuth::class, 'send']);
Route::patch('otp/verify', [OtpControllerAuth::class, 'verify']);

