<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // Tidak memakai exists: mencegah user enumeration.
            'email' => ['bail', 'required', 'string', 'max:255', 'email'],
        ];
    }

    public function attributes(): array
    {
        return ['email' => 'email'];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email wajib diisi.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.email' => 'Email harus berupa format email yang valid.',

        ];
    }
}
