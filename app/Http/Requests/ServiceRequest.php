<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_tag' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'full_description' => ['nullable', 'string'],
            'image' => ['nullable', 'file', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:20480'],
            'image_remove' => ['nullable', 'boolean'],
            'gallery_images' => ['nullable', 'array', 'max:4'],
            'gallery_images.*' => ['nullable', 'file', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:20480'],
            'remove_gallery_images' => ['nullable', 'array'],
            'remove_gallery_images.*' => ['nullable', 'integer'],
            'material' => ['nullable', 'string', 'max:255'],
            'colors' => ['nullable', 'string', 'max:255'],
            'finishing' => ['nullable', 'string', 'max:255'],
            'warranty' => ['nullable', 'string', 'max:255'],
            'estimation' => ['nullable', 'string', 'max:255'],
            'order_number' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul layanan wajib diisi.',
            'image.file' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus berupa JPEG, JPG, PNG, WEBP, atau SVG.',
            'image.max' => 'Ukuran file gambar tidak boleh melebihi 20MB.',
        ];
    }
}