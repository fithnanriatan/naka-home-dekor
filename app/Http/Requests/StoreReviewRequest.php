<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Kepemilikan proyek & status completed dicek di controller,
        // supaya bisa dikembalikan sebagai pesan error yang ramah, bukan 403 mentah.
        return true;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Silakan pilih rating.',
            'comment.required' => 'Komentar wajib diisi.',
        ];
    }
}