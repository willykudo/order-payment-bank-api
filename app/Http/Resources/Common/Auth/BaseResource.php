<?php

namespace App\Http\Resources\Common\Auth;

use Illuminate\Http\Resources\Json\JsonResource;

class BaseResource extends JsonResource 
{
    
    public static $wrap = null;

    public function toArray($request): array 
    {
        return [
            'success' => true,
            'message' => '',
            'data' => parent::toArray($request),
        ];
    }
}
