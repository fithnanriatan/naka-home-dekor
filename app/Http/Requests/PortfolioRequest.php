<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $portfolio = $this->route('portfolio');

        return [
            'project_id' => [
                'nullable',
                Rule::exists('projects', 'id')->where(
                    fn ($query) => $query->where('status', Project::STATUS_COMPLETED)
                ),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'completed_at' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'order_number' => ['nullable', 'integer', 'min:0'],

            'images' => ['required', 'array', 'min:1', 'max:8'],
            'images.*.existing_id' => [
                'nullable',
                Rule::exists('portfolio_images', 'id')->where(
                    fn ($query) => $query->where('portfolio_id', $portfolio?->id)
                ),
            ],
            'images.*.file' => ['nullable', 'image', 'max:5120'],
            'images.*.gallery_path' => ['nullable', 'string'],
            'images.*.type' => ['nullable', Rule::in(['before', 'after'])],
            'images.*.remove' => ['nullable', 'boolean'],

            'cover_index' => ['required'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $rows = $this->input('images', []);
            $files = $this->file('images', []);
            $coverIndex = (string) $this->input('cover_index');

            $remaining = 0;
            $coverFound = false;

            $allIndexes = array_unique(array_merge(array_keys($rows), array_keys($files)));

            foreach ($allIndexes as $index) {
                $row = $rows[$index] ?? [];
                if (! empty($row['remove'])) {
                    continue;
                }

                $hasSource = ! empty($row['existing_id'])
                    || ! empty($row['gallery_path'])
                    || isset($files[$index]['file']);

                if (! $hasSource) {
                    $validator->errors()->add("images.$index.file", 'Slot gambar ini harus diisi (upload atau pilih dari galeri) atau dihapus.');
                    continue;
                }

                $remaining++;

                if ((string) $index === $coverIndex) {
                    $coverFound = true;
                }
            }

            if ($remaining < 1) {
                $validator->errors()->add('images', 'Portofolio harus memiliki minimal 1 gambar.');
            }

            if ($remaining > 8) {
                $validator->errors()->add('images', 'Portofolio maksimal memiliki 8 gambar.');
            }

            if (! $coverFound) {
                $validator->errors()->add('cover_index', 'Pilih salah satu gambar yang tersisa sebagai cover.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'project_id.exists' => 'Proyek yang dipilih tidak valid atau belum berstatus selesai.',
            'title.required' => 'Judul portofolio wajib diisi.',
            'images.required' => 'Tambahkan minimal 1 gambar.',
            'images.min' => 'Tambahkan minimal 1 gambar.',
            'images.max' => 'Maksimal 8 gambar per portofolio.',
            'images.*.file.image' => 'File harus berupa gambar.',
            'cover_index.required' => 'Pilih salah satu gambar sebagai cover.',
        ];
    }
}