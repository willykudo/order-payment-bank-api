<?php

namespace App\Common\Auth\DTOs;

class SendOtpDTO {
    
    public string $address;
    public int $otpPurposeId;
    public string $type;

    public function __construct(array $data) {
        $this->address = $data['address'];
        $this->otpPurposeId = $data['otp_purpose_id'];
        $this->type = $data['type'];
    }
}