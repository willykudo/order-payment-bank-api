<?php

namespace App\Common\Auth\DTOs;

class SendOtpDTO {
    // camelCase properties
    public string $address;
    public int $otp_purpose_id;
    public string $type;

    public function __construct(array $data) {
        $this->address = $data['address'];
        $this->otp_purpose_id = $data['otp_purpose_id'];
        $this->type = $data['type'];
    }
}