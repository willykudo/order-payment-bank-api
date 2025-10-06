<?php

namespace App\Modules\Auth\DTOs;

class SendOtpDTO {
    
    public string $address;
    public int $otpPurposeId;
    public string $type;

    /**
     * @param array{address:string,otp_purpose_id:int,type:string} $data
     */
    public function __construct(array $data) {
        $this->address = $data['address'];
        $this->otpPurposeId = $data['otp_purpose_id'];
        $this->type = $data['type'];
    }
}