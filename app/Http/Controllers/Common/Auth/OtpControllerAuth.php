<?php

namespace App\Http\Controllers\Common\Auth;

use Illuminate\Http\Request;
use App\Common\Auth\Actions\SendOtpAction;
use App\Common\Auth\Actions\VerifyOtpAction;
use App\Common\Auth\DTOs\SendOtpDTO;
use App\Common\Auth\DTOs\VerifyOtpDTO;
use App\Http\Requests\Common\Auth\SendOtpRequest;
use App\Http\Requests\Common\Auth\VerifyOtpRequest;
use App\Http\Controllers\Controller;
use App\Common\Auth\Models\Otp;
use App\Http\Resources\Common\Auth\OtpResource;

class OtpControllerAuth extends Controller {

    public function send(SendOtpRequest $request, SendOtpAction $action) {
        $dto = new SendOtpDTO($request->validated());
        $otp = $action->execute($dto);

        return new OtpResource($otp);
    }

    public function verify(VerifyOtpRequest $request, VerifyOtpAction $action) {
        
        $dto = new VerifyOtpDTO($request->validated());
        $otp = Otp::with('purpose')->find($dto->otpId);
        $otp = $action->execute($dto, $otp->purpose->name);

        return new OtpResource($otp);
    }
}