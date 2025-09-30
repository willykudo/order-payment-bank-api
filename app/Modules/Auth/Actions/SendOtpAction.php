<?php 

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\DTOs\SendOtpDTO;
use App\Modules\Auth\Models\Otp;
use App\Modules\Auth\Jobs\SendOtpEmail;

class SendOtpAction{
    public function execute(SendOtpDTO $dto): Otp {
        $otp = Otp::create([
            'otp_purpose_id' => $dto->otp_purpose_id,
            'address' => $dto->address,
            'type' => $dto->type,
            'code' => (string) random_int(100000, 999999),
            'expired_at' => now()->addMinute(5),
            'attemps_count' => 0,
            'max_attemps' => 5,
        ]);

        if($dto->type === 'email') {
            SendOtpEmail::dispatch($otp);
        }

        return $otp;
    }
}