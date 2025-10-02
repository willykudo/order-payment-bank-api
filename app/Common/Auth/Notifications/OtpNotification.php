<?php

namespace App\Common\Auth\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Common\Auth\Models\Otp;

class OtpNotification extends Notification {
    
    protected Otp $otp;

    public function __construct(Otp $otp){
        $this->otp = $otp;
    }

    public function via($notifiable){
        return ['mail'];
    }

    public function toMail($notifiable) {
        return (new MailMessage)
            ->subject('Your OTP Code')
            ->line("{$this->otp->purpose->name}")
            ->line("Your OTP code is: {$this->otp->code}")
            ->line("It will expire at {$this->otp->expired_at->format('H:i:s')}")
            ->line('If you did not request this, ignore this email.');
    }
}
