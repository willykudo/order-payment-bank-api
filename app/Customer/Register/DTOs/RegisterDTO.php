<?php

namespace App\Customer\Register\DTOs;

class RegisterDTO {
    
    public int $otp_id;
    public string $email;
    public string $password;
    public string $name;
    public ?string $photo = null;
    public ?string $phone = null;

    public function __construct(array $data) {
        $this->otp_id = $data['otp_id'];
        $this->email = $data['email'];
        $this->password = $data['password'];
        $this->name = $data['name'];
        $this->photo = $data['photo'] ?? null;
        $this->phone = $data['phone'] ?? null;
    }
}