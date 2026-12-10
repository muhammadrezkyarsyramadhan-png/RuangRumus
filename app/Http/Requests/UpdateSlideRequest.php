<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'subtopic_id' => ['required', 'exists:subtopics,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in([
                'teks-ilustrasi',
                'pengertian',
                'rumus',
                'contoh',
                'langkah',
                'catatan',
            ])],
            'content' => ['required', 'string'],
            'latex_formula' => ['nullable', 'string'],
            'formula_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'formula_image_caption' => ['nullable', 'string', 'max:255'],
            'illustration_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'illustration_image_caption' => ['nullable', 'string', 'max:255'],
            'remove_formula_image' => ['nullable', 'boolean'],
            'remove_illustration_image' => ['nullable', 'boolean'],
            'steps_text' => ['nullable', 'string'],
            'note' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['published', 'draft'])],
            'sort_order' => ['required', 'integer', 'min:1'],
            'redirect_to' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'formula_image.image' => 'Gambar rumus harus berupa file gambar.',
            'formula_image.mimes' => 'Format gambar rumus harus PNG, JPG, atau WEBP.',
            'formula_image.max' => 'Ukuran gambar rumus maksimal 5 MB.',
            'formula_image.uploaded' => 'Gambar rumus gagal diunggah. Pastikan ukurannya tidak lebih dari 5 MB.',
            'illustration_image.image' => 'Gambar ilustrasi harus berupa file gambar.',
            'illustration_image.mimes' => 'Format gambar ilustrasi harus PNG, JPG, atau WEBP.',
            'illustration_image.max' => 'Ukuran gambar ilustrasi maksimal 5 MB.',
            'illustration_image.uploaded' => 'Gambar ilustrasi gagal diunggah. Pastikan ukurannya tidak lebih dari 5 MB.',
            'formula_image_caption.max' => 'Keterangan gambar rumus maksimal 255 karakter.',
            'illustration_image_caption.max' => 'Keterangan gambar ilustrasi maksimal 255 karakter.',
        ];
    }
}
