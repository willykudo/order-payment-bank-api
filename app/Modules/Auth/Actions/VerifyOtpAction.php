<?php 

namespace App\Modules\Auth\Actions;

use Carbon\Carbon;
use App\Modules\Auth\Models\Otp;
use App\Http\Traits\OtpThrottle;
use App\Modules\Auth\DTOs\VerifyOtpDTO;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class VerifyOtpAction {

    use OtpThrottle;

    /**
     * Execute OTP verification.
     *
     * @param VerifyOtpDTO $dto
     * @return Otp
     */

    public function execute(VerifyOtpDTO $dto, ?string $expectedPurpose = null): Otp {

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
            $otp->attemps_count++;
            $otp->save();
            throw ValidationException::withMessages([
                'code' => 'Invalid OTP code'
            ]);
        }

        $otp->update(['used_at' => now()]);
        return $otp;
    }
}
