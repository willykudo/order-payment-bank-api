<?php

namespace App\Customer\Register\DTOs;

class ResetPasswordDTO {
    public int $otpId;
    public string $password;
    public string $newPassword;

    public function __construct(array $data){
        $this->otpId = $data['otp_id'];
        $this->password = $data['password'];
        $this->newPassword = $data['new_password'];
    } 
}