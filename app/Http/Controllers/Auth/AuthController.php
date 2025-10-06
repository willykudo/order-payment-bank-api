<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Base\BaseResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SendOtpRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Http\Requests\Auth\ForgetPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Modules\Auth\Models\Customer;
use App\Modules\Auth\Models\Otp;
use App\Modules\Auth\Actions\RegisterAction;
use App\Modules\Auth\Actions\LoginAction;
use App\Modules\Auth\Actions\LoginAdminAction;
use App\Modules\Auth\Actions\SendOtpAction;
use App\Modules\Auth\Actions\ResetPasswordAction;
use App\Modules\Auth\Actions\VerifyOtpAction;
use App\Modules\Auth\DTOs\RegisterDTO;
use App\Modules\Auth\DTOs\SendOtpDTO;
use App\Modules\Auth\DTOs\ResetPasswordDTO;
use App\Modules\Auth\DTOs\VerifyOtpDTO;
use App\Http\Resources\Auth\CustomerResource;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\Auth\AdminResource;
use App\Http\Resources\Auth\OtpResource;

class AuthController extends Controller
{
    public function registerCustomer(RegisterUserRequest $request, RegisterAction $action)
    {
        $dto = new RegisterDTO($request->validated()); 
        $customer = DB::transaction(function () use ($action, $dto)
        { 
            return $action->execute($dto);
        });
        
        return new CustomerResource($customer);
    }

    public function loginCustomer(LoginRequest $request, LoginAction $action) 
    {
        $customer = $action->execute($request->email, $request->password);
        return new CustomerResource($customer);
    }

    public function logoutCustomer(Request $request) 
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

    public function loginAdmin(LoginRequest $request, LoginAdminAction $action) 
    {
        $admin = $action->execute($request->email, $request->password);
        return new AdminResource($admin);
    }

    public function send(SendOtpRequest $request, SendOtpAction $action) 
    {       
        $dto = new SendOtpDTO($request->validated());
        $otp = DB::transaction(function () use ($action, $dto) {
            return $action->execute($dto);
        });

        return new OtpResource($otp);
    }

    public function verify(VerifyOtpRequest $request, VerifyOtpAction $action) 
    {   
        $dto = new VerifyOtpDTO($request->validated());
        $otp = Otp::with('purpose')->find($dto->otpId);
        $otp = $action->execute($dto, $otp->purpose->name);

        return new OtpResource($otp);
    }
}
