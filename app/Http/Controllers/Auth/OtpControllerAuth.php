<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Modules\Auth\Actions\SendOtpAction;
use App\Modules\Auth\Actions\VerifyOtpAction;
use App\Modules\Auth\DTOs\SendOtpDTO;
use App\Modules\Auth\DTOs\VerifyOtpDTO;
use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Http\Controllers\Controller;

class OtpControllerAuth extends Controller {

    public function send(SendOtpRequest $request, SendOtpAction $action) {
        $dto = new SendOtpDTO($request->validate());
        $otp = $action->execute($dto);

        return response()->json([
            'message' => 'OTP sent',
            'otp_id' => $otp->id
        ]);
    }

    public function verify(VerifyOtpRequest $request, VerifyOtpAction $action) {
        $dto = new VerifyOtpDTO($request->validate());
        $otp = $action->execute($dto);

        return response()->json([
            'message' => 'OTP verified succesfully'
            'otp_id' => $otp->id
        ]);
    }
}