<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Models\User;
use App\Http\Base\Auth\BaseLogin;

class LoginAction extends BaseLogin 
{
    public function __construct() 
    {
        $this->model = User::class;
        $this->relation = 'customer';
        $this->identifierField = 'email';
        $this->tokenName = 'customer-auth';
    }
}