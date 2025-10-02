<?php

namespace App\Customer\Auth\Actions;

use App\Customer\Auth\DTOs\LoginDTO;
use App\Common\Auth\Models\Otp;
use App\Common\Auth\Models\User;
use App\Customer\Auth\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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
        $user = User::query()
            ->with('customer')
            ->where('email', $dto->email)
            ->where('is_active', true)
            ->first();

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect.',
                'password' => 'The provided credentials are incorrect.',
            ]);
        }

        if (!$user->customer) {
            throw new ModelNotFoundException('Customer profile not found');
        }

        $token = $user->createToken('customer-auth')->plainTextToken;

        $user->customer->access_token = $token;

        return $user->customer;
    }
}
