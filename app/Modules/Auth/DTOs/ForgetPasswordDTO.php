<?php

namespace App\Modules\Auth\DTOs;

use App\Http\Base\BaseDTO;

class ForgetPasswordDTO extends BaseDTO {
    public string $address;
}