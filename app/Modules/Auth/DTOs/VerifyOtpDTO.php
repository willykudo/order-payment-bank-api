<?php 

namespace App\Modules\Auth\DTOs;

class VerifyOtpDTO {
    
    public int $otpId;
    public string $code;

    /**
     * @param array{otp_id:int,code:string} $data
     */
    public function __construct(array $data) {
        $this->otpId = $data['otp_id'];
        $this->code = $data['code'];
    }

}