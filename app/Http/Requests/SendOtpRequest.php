<?php 

namespace Illuminate\Foundation\Http\FormRequest;

class SendOtpRequest extends FormRequest {

    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'address' => ['required', 'string'],
            'otp_purpose' => ['required', 'integer', 'exists:otp_purpose_id'],
            'type' => ['required', 'in:email, whatsapp'],
        ];
    }
}