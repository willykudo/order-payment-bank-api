<?php

namespace App\Http\Resources\Customer\Auth;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Customer\Auth\Models\Customer;

class CustomerResource extends JsonResource 
{
    public function toArray($request): array 
    {
        /** @var Customer $this */
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'photo' => $this->photo,
            'address' => $this->address,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'access_token' => $this->when(isset($this->access_token), $this->access_token),
        ];
    }
}