<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DeleteExpiredOtps extends Command
{
    protected $signature = 'otp:cleanup';
    protected $description = 'Delete expired OTP records';

    public function handle()
    {
        $deleted = Otp::where('expired_at', '<', Carbon::now())->delete();
        $this->info("Deleted {$deleted} expired OTP(s).");
    }
}
