<?php

namespace App\Http\Requests\Customer\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest 
{

    public function authorize(): bool 
    {
        return true;
    }

    public function rules(): array 
    {
        return [
            'otp_id' => ['required', 'integer', 'exists:otp,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['required', 'string', 'max:15', 'unique:users,phone'],
            'photo' => ['nullable', 'string', 'max:255'],
        ];
    }
}