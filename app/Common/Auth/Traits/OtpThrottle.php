<?php

namespace App\Common\Auth\Traits;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

trait OtpThrottle 
{

    protected function checkOtpThrottle(string $otpId, ?string $email = null): void
    {
        $ip = request()->ip();

        $otpKey = "otp:{$ip}:{$otpId}";
        if (RateLimiter::tooManyAttempts($otpKey, 2)) 
        {
            throw ValidationException::withMessages([
                'otp' => 'Too many attempts for this OTP. Please try again later.'
            ]);
        }

        $ipKey = "ip:{$ip}";
        if (RateLimiter::tooManyAttempts($ipKey, 10)) {
            throw ValidationException::withMessages([
                'otp' => 'Too many attempts from this IP. Please slow down.'
            ]);
        }

        if ($email) {
            $emailKey = "email:" . strtolower($email);
            if (RateLimiter::tooManyAttempts($emailKey, 5)) {
                throw ValidationException::withMessages([
                    'otp' => 'Too many attempts for this email. Please try again later.'
                ]);
            }
            RateLimiter::hit($emailKey, 60); 
        }

        RateLimiter::hit($otpKey, 60);
        RateLimiter::hit($ipKey, 60);
    }

}
