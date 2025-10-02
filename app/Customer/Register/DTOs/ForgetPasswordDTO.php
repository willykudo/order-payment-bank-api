<?php

namespace App\Customer\Register\DTOs;

class ForgetPasswordDTO {
    public string $address;

    public function __construct(array $data){
        $this->address = $data['address'];
    } 
}