<?php

namespace App\Modules\Auth\Notifications;

use App\Modules\Auth\Models\Otp;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OtpNotification extends Notification {
    
    protected Otp $otp;

    public function __construct(Otp $otp){
        $this->otp = $otp;
    }

    /**
     * @param mixed $notifiable
     * @return array<int,string>
     */
    public function via(mixed $notifiable){
        return ['mail'];
    }

    /**
     * @param mixed $notifiable
     */
    public function toMail(mixed $notifiable): MailMessage {
        return (new MailMessage)
            ->subject('Your OTP Code')
            ->line("{$this->otp->purpose->name}")
            ->line("Your OTP code is: {$this->otp->code}")
            ->line("It will expire at {$this->otp->expired_at->format('H:i:s')}")
            ->line('If you did not request this, ignore this email.');
    }
}
