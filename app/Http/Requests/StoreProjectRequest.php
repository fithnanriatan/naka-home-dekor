<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi role sudah ditangani middleware `role:admin` pada grup route.
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_mode' => ['required', 'in:existing,new'],

            'customer_id' => ['nullable', 'required_if:customer_mode,existing', 'exists:users,id'],

            'customer_name' => ['nullable', 'required_if:customer_mode,new', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'required_if:customer_mode,new', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:255'],

            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'target_date' => ['nullable', 'date', 'after_or_equal:start_date'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit' => ['required', 'string', 'max:50'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required_if' => 'Silakan pilih customer.',
            'customer_name.required_if' => 'Nama customer wajib diisi.',
            'customer_phone.required_if' => 'No. WhatsApp customer wajib diisi.',
            'name.required' => 'Nama proyek wajib diisi.',
            'items.required' => 'Tambahkan minimal satu item pekerjaan.',
            'items.min' => 'Tambahkan minimal satu item pekerjaan.',
            'items.*.description.required' => 'Uraian item wajib diisi.',
            'items.*.quantity.required' => 'Qty wajib diisi.',
            'items.*.quantity.min' => 'Qty harus lebih dari 0.',
            'items.*.unit.required' => 'Satuan wajib diisi.',
            'items.*.unit_price.required' => 'Harga satuan wajib diisi.',
        ];
    }
}
