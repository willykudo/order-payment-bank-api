<?php

namespace App\Customer\Auth\DTOs;

class LoginDTO {
    
    public string $email;
    public string $password;

    public function __construct(array $data) {
        $this->email = $data['email'];
        $this->password = $data['password'];
    }
}