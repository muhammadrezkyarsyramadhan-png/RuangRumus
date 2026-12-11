<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportStudentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'extensions:csv,txt,xlsx', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Pilih file daftar siswa terlebih dahulu.',
            'file.mimes' => 'File harus berformat .xlsx, .csv, atau .txt.',
            'file.extensions' => 'Ekstensi file harus .xlsx, .csv, atau .txt.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ];
    }
}
