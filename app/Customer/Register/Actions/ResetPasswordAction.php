<?php

namespace App\Customer\Register\Actions;
use App\Customer\Register\DTOs\ResetPasswordDTO;
use App\Http\Requests\Customer\ResetPasswordRequest;
use App\Common\Auth\Models\Otp;
use App\Common\Auth\Models\User;
use Illuminate\Support\Facades\Hash;

class ResetPasswordAction {
    public function execute(ResetPasswordDTO $dto){
        $otp = Otp::find($dto->otpId);

        if (!$otp || !$otp->usedAt) { 
            throw new \Exception("Invalid or unused OTP");
        }

        $user = User::where('email', $otp->address)->first();

        if (!$user) {
            throw new \Exception("User not found for this OTP");
        }

        $user->password = bcrypt($dto->newPassword);
        $user->save();

        return $user;
    }
}
