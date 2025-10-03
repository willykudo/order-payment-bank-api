<?php

namespace App\Customer\Auth\Actions;

use App\Http\Base\Auth\BaseLogin;
use App\Common\Auth\Models\User;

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