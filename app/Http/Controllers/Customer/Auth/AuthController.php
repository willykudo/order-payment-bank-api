<?php

namespace App\Http\Controllers\Customer\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\Auth\ForgetPasswordRequest;
use App\Http\Requests\Customer\Auth\RegisterUserRequest;
use App\Customer\Auth\DTOs\RegisterDTO;
use App\Customer\Auth\Actions\RegisterAction;
use App\Http\Requests\Common\Auth\LoginRequest;
use App\Customer\Auth\DTOs\LoginDTO;
use App\Customer\Auth\Actions\LoginAction;
use App\Common\Auth\Actions\SendOtpAction;
use App\Common\Auth\DTOs\SendOtpDTO;
use App\Customer\Auth\Models\Customer;
use App\Http\Requests\Customer\Auth\ResetPasswordRequest;
use App\Customer\Auth\DTOs\ResetPasswordDTO;
use App\Customer\Auth\Actions\ResetPasswordAction;
use App\Http\Resources\Customer\Auth\CustomerResource;
use App\Http\Resources\Customer\Auth\UserResource;
use App\Http\Resources\Common\Auth\BaseResource;
use App\Http\Resources\Common\Auth\OtpResource;


class AuthController extends Controller
{
    public function register(RegisterUserRequest $request, RegisterAction $action)
    {
        $dto = new RegisterDTO($request->validated()); 
        $customer = DB::transaction(function () use ($action, $dto)
        { 
            return $action->execute($dto);
        });
        
        return new CustomerResource($customer);
    }

    public function login(LoginRequest $request, LoginAction $action) 
    {
        $customer = $action->execute($request->email, $request->password);
        return new CustomerResource($customer);
    }

    public function logout(Request $request) 
    {

        $request->user()->currentAccessToken()->delete();

        return new BaseResource([
            'success' => true,
        ]);
    }

    public function forgetPassword(ForgetPasswordRequest $request, SendOtpAction $action) 
    {

        $customer = Customer::where('address', $request->address)->first();

        if (!$customer) return new BaseResource(['message' => 'Customer not found with this address']);

        $dto = new SendOtpDTO([
            'otp_purpose_id' => 2,
            'address' => $request->address,
            'type' => 'email',
        ]);

        $otp = $action->execute($dto);        
        return new OtpResource($otp);
    }

    public function resetPassword(ResetPasswordRequest $request, ResetPasswordAction $action) 
    {
        $dto = new ResetPasswordDTO($request->validated());
        $user = DB::transaction(function () use ($action, $dto) 
        { 
            return $action->execute($dto); 
        });

        return new UserResource($user);
    }
}
