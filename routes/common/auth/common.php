<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Common\Auth\OtpControllerAuth;

Route::post('/otp/send', [OtpControllerAuth::class, 'send']);
Route::patch('/otp/verify', [OtpControllerAuth::class, 'verify']);
