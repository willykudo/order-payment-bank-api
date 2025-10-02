<?php

namespace App\Http\Controllers\Common\Auth;

use Illuminate\Http\Request;
use App\Common\Auth\Actions\SendOtpAction;
use App\Common\Auth\Actions\VerifyOtpAction;
use App\Common\Auth\DTOs\SendOtpDTO;
use App\Common\Auth\DTOs\VerifyOtpDTO;
use App\Http\Requests\Common\SendOtpRequest;
use App\Http\Requests\Common\VerifyOtpRequest;
use App\Http\Controllers\Controller;
use App\Common\Auth\Models\Otp;

class OtpControllerAuth extends Controller {

    public function send(SendOtpRequest $request, SendOtpAction $action) {
        $dto = new SendOtpDTO($request->validated());
        $otp = $action->execute($dto);

        return response()->json([
            'otp_id' => $otp->id
        ]);
    }

    public function verify(VerifyOtpRequest $request, VerifyOtpAction $action) {
        
        $dto = new VerifyOtpDTO($request->validated());
        $otp = Otp::with('purpose')->find($dto->otpId);
        $otp = $action->execute($dto, $otp->purpose->name);

        return response()->json([
            'otp_id' => $otp->id
        ]);
    }
}