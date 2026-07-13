<?php

namespace App\Http\Requests;

use App\Models\ProjectItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Otorisasi role sudah ditangani middleware `role:admin` pada grup route.
        return true;
    }

    public function rules(): array
    {
        $project = $this->route('project');

        return [
            'notes' => ['nullable', 'string'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => [
                'required',
                // Pastikan item benar-benar milik proyek ini, bukan proyek lain.
                Rule::exists('project_items', 'id')->where(
                    fn ($query) => $query->where('project_id', $project->id)
                ),
            ],
            'items.*.status' => [
                'required',
                Rule::in([
                    ProjectItem::STATUS_PERSIAPAN,
                    ProjectItem::STATUS_PROSES,
                    ProjectItem::STATUS_SELESAI,
                    ProjectItem::STATUS_DITUNDA,
                ]),
            ],

            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'max:5120'], // maks 5MB per foto
        ];
    }

    public function messages(): array
    {
        return [
            'items.*.id.required' => 'Data item tidak valid.',
            'items.*.id.exists' => 'Item tidak ditemukan pada proyek ini.',
            'items.*.status.required' => 'Status wajib dipilih.',
            'items.*.status.in' => 'Status tidak valid.',
            'photos.*.image' => 'File harus berupa gambar.',
            'photos.*.max' => 'Ukuran foto maksimal 5MB.',
        ];
    }
}