<?php

namespace App\Customer\Auth\DTOs;
use App\Common\BaseDTO;

class LoginDTO extends BaseDTO {
    
    public string $email;
    public string $password;

}