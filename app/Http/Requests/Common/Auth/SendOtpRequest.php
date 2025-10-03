<?php 

namespace App\Http\Requests\Common\Auth;

use Illuminate\Foundation\Http\FormRequest;

class SendOtpRequest extends FormRequest 
{

    public function authorize(): bool 
    {
        return true;
    }

    public function rules(): array 
    {
        return [
            'address' => ['required', 'string'],
            'otp_purpose_id' => ['required', 'integer', 'exists:otp_purpose,id'],
            'type' => ['required', 'in:email,whatsapp'],
        ];
    }
}