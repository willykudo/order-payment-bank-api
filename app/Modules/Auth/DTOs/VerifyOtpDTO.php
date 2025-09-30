<?php 

namespace App\Modules\Auth\DTOs;

class VerifyOtpDTO {
    
    public int $otp_id;
    public string $code;

    public function __construct(array $data){
        $this->otp_id = $data['otp_id'];
        $this->code = $data['code'];
    } 
}