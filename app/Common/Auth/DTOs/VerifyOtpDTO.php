<?php 

namespace App\Common\Auth\DTOs;

class VerifyOtpDTO {
    
    public int $otpId;
    public string $code;

    public function __construct(array $data) {
        $this->otpId = $data['otp_id'];
        $this->code = $data['code'];
    }

}