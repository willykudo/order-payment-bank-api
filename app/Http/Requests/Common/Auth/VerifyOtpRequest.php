<?php

namespace App\Http\Requests\Common\Auth;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'otp_id' => ['required','integer','exists:otp,id'],
            'code' => ['required','string'],
        ];
    }
}
