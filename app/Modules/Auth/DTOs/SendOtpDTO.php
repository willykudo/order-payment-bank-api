<?php

namespace App\Modules\Auth\DTOs;

class SendOtpDTO {
    public string $address;
    public int $otp_purpose_id;
    public string $type;

    public function __construct(array $data) {
        $this->address = $data['address'];
        $this->otp_purpose_id = $data['otp_purpose_id'];
        $this->type = $data['type'];
    }
}