<?php

namespace App\Http\Resources\Admin;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource 
{
    public function toArray($request): array 
    {
        /** @var \App\Admin\Auth\Models\Admin $this */
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'photo' => $this->photo,
            'role' => $this->role,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'access_token' => $this->when(isset($this->access_token), $this->access_token),
        ];
    }
}