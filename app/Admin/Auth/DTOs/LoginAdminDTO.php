<?php

namespace App\Admin\Auth\DTOs;

use App\Http\Base\BaseDTO;

class LoginAdminDTO extends BaseDTO {

    public string $username;
    public string $password;

}