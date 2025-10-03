<?php

namespace App\Http\Resources\Common\Auth;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Common\Auth\Models\Otp;

class OtpResource extends JsonResource 
{
    public function toArray($request): array 
    {
        /** @var Otp $this */
        return [
            'id' => $this->id,
            'otp_purpose_id' => $this->otp_purpose_id,
            'address' => $this->address,
            'type' => $this->type,
            'code' => $this->code,
            'used_at' => $this->used_at,
            'expired_at' => $this->expired_at,
            'attemps_count' => $this->attemps_count,
            'max_attemps' => $this->max_attemps,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}