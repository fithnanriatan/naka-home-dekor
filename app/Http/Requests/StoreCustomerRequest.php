<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi role sudah ditangani middleware `role:admin` pada grup route.
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama customer wajib diisi.',
            'phone.required' => 'No. WhatsApp wajib diisi.',
            'phone.unique' => 'No. WhatsApp ini sudah terdaftar sebagai customer lain.',
        ];
    }
}