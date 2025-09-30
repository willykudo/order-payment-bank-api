<?php 

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\DTOs\VerifyOtpDTO;
use App\Modules\Auth\Models\Otp;
use Carbon\Carbon;

class VerifyOtpAction {
    
    public function execute(VerifyOtpDTO $dto): bool {
        $otp = Otp::find($dto->otp_id);

        if (!$otp) {
            throw new \Exception('OTP not found');
        }

        if ($otp->used_at !== null) {
            throw new \Exception('OTP already used');
        }

        if ($otp->expired_at < Carbon::now()) {
            throw new \Exception('OTP expired');
        }

        if ($otp->attemps_count >= $otp->max_attemps) {
            throw new \Exception('OTP max attemps exceeded');
        }

        if ($otp->code !== $dto->code) {
            $otp->attemps_count += 1;
            $otp->save();
            throw new \Exception('OTP code invalid');
        }

        $otp->used_at = now();
        $otp->save();

        return true;
    }
}
