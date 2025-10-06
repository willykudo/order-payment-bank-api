<?php 

namespace App\Modules\Auth\Jobs;

use App\Modules\Auth\Models\Otp;
use App\Modules\Auth\Notifications\OtpNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class SendOtpEmail implements ShouldQueue {

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Otp $otp;

    public function __construct(Otp $otp) {
        $this->otp = $otp;
    }

    public function handle(): void {
        Notification::route('mail', $this->otp->address)
            ->notify(new OtpNotification($this->otp));
    }

}