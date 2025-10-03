<?php 

namespace App\Common\Auth\Actions;

use App\Common\Auth\DTOs\VerifyOtpDTO;
use App\Common\Auth\Models\Otp;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\RateLimiter;
use App\Common\Auth\Traits\OtpThrottle;
use Carbon\Carbon;

class VerifyOtpAction {

    use OtpThrottle;

    /**
     * Execute OTP verification.
     *
     * @param VerifyOtpDTO $dto
     * @return Otp
     */

    public function execute(VerifyOtpDTO $dto, ?string $expectedPurpose = null): Otp {

        $this->checkOtpThrottle($dto->otpId, $dto->email ?? null);

        $query = Otp::with('purpose')
            ->where('id', $dto->otpId)
            ->where('expired_at', '>', Carbon::now())
            ->whereColumn('attemps_count', '<', 'max_attemps')
            ->whereNull('used_at');

        if ($expectedPurpose) {
            $query->whereHas('purpose', fn($q) => $q->where('name', $expectedPurpose));
        }

        $otp = $query->first();

        if (!$otp) {
            throw new ModelNotFoundException('OTP not found or invalid state');
        }

        if ($otp->code !== $dto->code) {
            $otp->increment('attemps_count');
            throw ValidationException::withMessages([
                'code' => 'Invalid OTP code'
            ]);
        }

        $otp->update(['used_at' => now()]);

        return $otp;
    }
}
