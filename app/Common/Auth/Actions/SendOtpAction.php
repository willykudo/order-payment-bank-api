<?php 

namespace App\Common\Auth\Actions;

use App\Common\Auth\DTOs\SendOtpDTO;
use App\Common\Auth\Models\Otp;
use App\Common\Auth\Jobs\SendOtpEmail;

class SendOtpAction{

    /**
     * Execute OTP sending.
     *
     * @param SendOtpDTO $dto
     * @return Otp
     */
    public function execute(SendOtpDTO $dto): Otp {
        
        $otp = Otp::create([
            'otp_purpose_id' => $dto->otpPurposeId,
            'address' => $dto->address,
            'type' => $dto->type,
            'code' => (string) random_int(100000, 999999),
            'expired_at' => now()->addMinute(5),
            'attemps_count' => 0,
            'max_attemps' => 5,
        ]);

        if($dto->type === 'email') {
            SendOtpEmail::dispatch($otp);
        } else {
            
        }

        return $otp;
    }
}