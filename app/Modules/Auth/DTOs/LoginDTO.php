<?php

namespace App\Modules\Auth\DTOs;

use App\Http\Base\BaseDTO;

class LoginDTO extends BaseDTO {
    
    public string $email;
    public string $password;

}