<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\ForgetPasswordRequest;
use App\Http\Requests\Customer\RegisterUserRequest;
use App\Customer\Register\DTOs\RegisterDTO;
use App\Customer\Register\Actions\RegisterAction;
use App\Http\Requests\Customer\LoginRequest;
use App\Customer\Register\DTOs\LoginDTO;
use App\Customer\Register\Actions\LoginAction;
use Illuminate\Http\Request;
use App\Common\Auth\Actions\SendOtpAction;
use App\Common\Auth\DTOs\SendOtpDTO;
use App\Customer\Register\Models\Customer;
use App\Http\Requests\Customer\ResetPasswordRequest;
use App\Customer\Register\DTOs\ResetPasswordDTO;
use App\Customer\Register\Actions\ResetPasswordAction;

class AuthController extends Controller
{
    public function register(RegisterUserRequest $request, RegisterAction $action)
    {
        $dto = new RegisterDTO($request->validated());
        $customer = $action->execute($dto);

        return response()->json([
            'message' => 'Customer registered successfully',
            'data' => $customer
        ], 201);
    }

    public function login(LoginRequest $request, LoginAction $action) {
        $dto = new LoginDTO($request->validated());
        $customer = $action->execute($dto);

        return response()->json([
            'message' => 'Login successful',
            'data' => $customer
        ], 200);
    }

    public function logout(Request $request) {

        // personal access token
        $request->user()->currentAccessToken()->delete();

        // api resource ya
        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    public function forgetPassword(ForgetPasswordRequest $request, SendOtpAction $action) {

        $customer = Customer::where('address', $request->address)->first();

        if (!$customer) {
            return response()->json([
                'message' => 'Email not found',
            ], 404);
        }

        $dto = new SendOtpDTO([
            'otp_purpose_id' => 2,
            'address' => $request->address,
            'type' => 'email',
        ]);
        $otp = $action->execute($dto);
        

        return response()->json([
            'message' => 'Password reset successful',
            'otp' => $otp->id,
        ], 200);
    }

    public function resetPassword(ResetPasswordRequest $request, ResetPasswordAction $action) {
        $dto = new ResetPasswordDTO($request->validated());
        $user = $action->execute($dto);

        return response()->json([
            'message' => 'Password reset successful',
            'data' => $user,
        ], 200);
    }
}
