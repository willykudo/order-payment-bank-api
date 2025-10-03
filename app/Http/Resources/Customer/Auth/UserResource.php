<?php

namespace App\Http\Resources\Customer\Auth;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Common\Auth\Models\User;
use Illuminate\Http\Request;

class UserResource extends JsonResource 
{
    public function toArray(Request $request) 
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'password' => $this->password,
            'email' => $this->email,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->udpated_at,
        ];
    }
}