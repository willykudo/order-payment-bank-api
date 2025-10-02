<?php

namespace App\Customer\Auth\Actions;
use App\Customer\Auth\DTOs\ResetPasswordDTO;
use App\Http\Requests\Customer\ResetPasswordRequest;
use App\Common\Auth\Models\Otp;
use App\Common\Auth\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ResetPasswordAction {
    public function execute(ResetPasswordDTO $dto){
        $otp = Otp::query()
            ->where('id', $dto->otpId)
            ->where('otp_purpose_id', 2)
            ->whereNotNull('used_at') 
            ->first();

        if (!$otp) { 
            throw new ModelNotFoundException("Invalid or unused OTP");
        }

        $user = User::query()
            ->where('email', $otp->address)
            ->first();

        if (!$user) {
            throw new ModelNotFoundException("User not found for this OTP");
        }

        $user->update([
            'password' => Hash::make($dto->newPassword),
        ]);

        return $user;
    }
}
