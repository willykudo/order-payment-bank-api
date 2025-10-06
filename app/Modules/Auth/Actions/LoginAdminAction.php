<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Models\User;
use App\Http\Base\Auth\BaseLogin;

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