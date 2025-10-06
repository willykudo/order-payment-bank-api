<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Models\Otp;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\Customer;
use App\Modules\Auth\DTOs\RegisterDTO;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
