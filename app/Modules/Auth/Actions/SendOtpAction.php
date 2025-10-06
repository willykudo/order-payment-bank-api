<?php 

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\DTOs\SendOtpDTO;
use App\Modules\Auth\Models\Otp;
use App\Modules\Auth\Jobs\SendOtpEmail;
use App\Http\Traits\OtpThrottle;

class SendOtpAction{

    use OtpThrottle;

    /**
     * Execute OTP sending.
     *
     * @param SendOtpDTO $dto
     * @return Otp
     */
    public function execute(SendOtpDTO $dto): Otp {
        
        $this->checkThrottle($dto->otpPurposeId);

        $otp = Otp::create([
            'otp_purpose_id' => $dto->otpPurposeId,
            'address' => $dto->address,
            'type' => $dto->type,
            'code' => (string) random_int(100000, 999999),
            'expired_at' => now()->addMinutes(5),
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