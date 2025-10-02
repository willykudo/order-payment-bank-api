<?php

namespace App\Customer\Auth\DTOs;

class ForgetPasswordDTO {
    public string $address;

    public function __construct(array $data){
        $this->address = $data['address'];
    } 
}