<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Siapa yang diizinkan bikin request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasinya.
     */
    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            'bank_name'     => ['nullable', 'string', 'max:100'],
            'bank_account'  => ['nullable', 'string', 'max:50'],
        ];
    }
}
