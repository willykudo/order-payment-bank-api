<?php 

namespace App\Common\Auth\Jobs;

use App\Common\Auth\Models\Otp;
use App\Common\Auth\Notifications\OtpNotification;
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

    public function handle() {
        Notification::route('mail', $this->otp->address)
            ->notify(new OtpNotification($this->otp));
    }

}