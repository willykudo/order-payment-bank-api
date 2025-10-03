<?php

namespace App\Http\Requests\Customer\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest 
{

    public function authorize(): bool 
    {
        return true;
    }

    public function rules(): array 
    {
        return [
            'otp_id' => ['required', 'integer', 'exists:otp,id'],
            'password' => ['required', 'string', 'min:8'],
            'new_password' => ['required', 'string', 'min:8'],
        ];
    }
}