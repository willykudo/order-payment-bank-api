<?php

namespace App\Customer\Register\Actions;

use App\Customer\Register\DTOs\RegisterDTO;
use App\Common\Auth\Models\User;
use App\Customer\Register\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Common\Auth\Models\Otp;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RegisterAction
{
    /**
     * Execute registration for a customer.
     *
     * @param RegisterDTO $dto
     * @return Customer
     */
    public function execute(RegisterDTO $dto): Customer
    {
            $otp = Otp::query()
                ->where('id', $dto->otpId)
                ->where('otp_purpose_id', 1) 
                ->whereNotNull('used_at')
                ->first();

            if (!$otp) {
                throw new ModelNotFoundException('OTP not found.');
            }

            $user = User::create([
                'email' => $dto->email,
                'password' => $dto->password,
                'phone' => $dto->phone,
                'is_active' => true,
            ]);

            $customer = Customer::create([
                'user_id' => $user->id,
                'name' => $dto->name,
                'photo' => $dto->photo,
                'address' => $dto->email, 
            ]);

            $customer->load('user');

            return $customer;
    }
}
