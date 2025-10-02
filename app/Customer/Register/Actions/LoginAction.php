<?php

namespace App\Customer\Register\Actions;

use App\Customer\Register\DTOs\LoginDTO;
use App\Common\Auth\Models\Otp;
use App\Common\Auth\Models\User;
use App\Customer\Register\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginAction
{
    /**
     * Execute login for a customer.
     *
     * @param LoginDTO $dto
     * @return Customer
     * @throws \Exception
     */
    public function execute(LoginDTO $dto): Customer
    {
        $user = User::where('email', $dto->email)->first();

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw new \Exception('Invalid credentials');
        }

        if (!$user->is_active) {
            throw new \Exception('User account is inactive');
        }

        $customer = $user->customer;

        if (!$customer) {
            throw new \Exception('Customer profile not found');
        }

        $token = $user->createToken('customer-auth')->plainTextToken;

        // handle beda device gimana?
        $customer->access_token = $token;

        return $customer;
    }
}
