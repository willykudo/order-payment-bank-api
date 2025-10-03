<?php

namespace App\Http\Requests\Customer\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ForgetPasswordRequest extends FormRequest 
{

    public function authorize(): bool 
    {
        return true;
    }

    public function rules(): array 
    {
        return [
            'address' => ['required', 'string'],
        ];
    }
}