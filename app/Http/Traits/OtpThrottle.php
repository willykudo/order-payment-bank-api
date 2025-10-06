<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

trait OtpThrottle 
{
    /**
     * Check OTP and IP throttling.
     *
     * @param int $otpId
     * @return void
     * @throws ValidationException
     */
    protected function checkThrottle(int $otpId): void
    {
        $ip = request()->ip();
        $otpKey = "otp:{$ip}:{$otpId}";
        $ipKey = "ip:{$ip}";

        // limit per OTP
        if (RateLimiter::tooManyAttempts($otpKey, 2)) {
            throw ValidationException::withMessages([
                'otp' => 'Too many attempts for this OTP. Please try again later.'
            ]);
        }

        // limit per IP
        if (RateLimiter::tooManyAttempts($ipKey, 10)) {
            throw ValidationException::withMessages([
                'otp' => 'Too many attempts from this IP. Please slow down.'
            ]);
        }

        RateLimiter::hit($otpKey, 60); 
        RateLimiter::hit($ipKey, 60); 
    }
}
