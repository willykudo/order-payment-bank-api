<?php 

namespace App\Common\Auth\Actions;

use App\Common\Auth\DTOs\VerifyOtpDTO;
use App\Common\Auth\Models\Otp;
use Carbon\Carbon;

class VerifyOtpAction {

    /**
     * Execute OTP verification.
     *
     * @param VerifyOtpDTO $dto
     * @return Otp
     */

    public function execute(VerifyOtpDTO $dto, ?string $expectedPurpose = null): Otp {
        $otp = Otp::with('purpose')->find($dto->otp_id);

        // query aja
        if (!$otp) {
            throw new \Exception('OTP not found');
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

        if ($expectedPurpose && $otp->purpose->name !== $expectedPurpose) {
            throw new \Exception('OTP purpose must be ' . $expectedPurpose);
        }

        $otp->used_at = now();
        $otp->save();

        return $otp;
    }
}
