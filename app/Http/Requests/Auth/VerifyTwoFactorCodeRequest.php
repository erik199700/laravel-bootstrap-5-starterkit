<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class VerifyTwoFactorCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'code' => ['nullable', 'digits:6'],
            'recovery_code' => ['nullable', 'string', 'max:32'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.digits' => 'Kode autentikasi harus terdiri dari 6 digit.',
            'recovery_code.max' => 'Kode pemulihan tidak valid.',
        ];
    }

    /**
     * Pastikan minimal satu jenis kredensial diisi.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (blank($this->input('code')) && blank($this->input('recovery_code'))) {
                $validator->errors()->add('code', 'Masukkan kode autentikasi atau kode pemulihan.');
            }
        });
    }
}
