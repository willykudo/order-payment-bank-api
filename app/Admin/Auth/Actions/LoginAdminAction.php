<?php

namespace App\Admin\Auth\Actions;

use App\Http\Base\Auth\BaseLogin;
use App\Common\Auth\Models\User;

class LoginAdminAction extends BaseLogin 
{
    public function __construct() 
    {
        $this->model = User::class;
        $this->relation = 'admin';
        $this->identifierField = 'email';
        $this->tokenName = 'admin-auth';
    }
}