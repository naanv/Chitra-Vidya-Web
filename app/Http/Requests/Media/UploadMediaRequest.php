<?php

namespace App\Http\Requests\Media;

use Illuminate\Foundation\Http\FormRequest;

class UploadMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'article_id' => ['nullable', 'exists:articles,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Berkas gambar wajib disertakan.',
            'file.image' => 'Berkas harus berupa gambar valid.',
            'file.mimes' => 'Format gambar yang diperbolehkan: JPG, PNG, atau WebP.',
            'file.max' => 'Ukuran gambar maksimal 5 MB.',
        ];
    }
}
