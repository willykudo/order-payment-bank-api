<?php

use Illuminate\Support\Facades\Artisan;
use App\Common\Auth\Models\Otp;

Artisan::command('otp:cleanup', function () {
    $deleted = Otp::where('expired_at', '<', now())->delete();
    $this->info("Deleted {$deleted} expired OTP(s).");
})->describe('Delete expired OTP records');
