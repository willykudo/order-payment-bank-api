<?php

namespace App\Customer\Register\DTOs;

class ResetPasswordDTO {
    public int $otp_id;
    public string $password;
    public string $new_password;

    public function __construct(array $data){
        $this->otp_id = $data['otp_id'];
        $this->password = $data['password'];
        $this->new_password = $data['new_password'];
    } 
}