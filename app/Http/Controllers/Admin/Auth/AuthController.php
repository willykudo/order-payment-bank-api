<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Common\Auth\LoginRequest;
use App\Http\Resources\Admin\AdminResource;
use App\Admin\Auth\Actions\LoginAdminAction;

class AuthController extends Controller 
{
    public function login(LoginRequest $request, LoginAdminAction $action) 
    {
        $admin = $action->execute($request->email, $request->password);
        return new AdminResource($admin);
    }
}