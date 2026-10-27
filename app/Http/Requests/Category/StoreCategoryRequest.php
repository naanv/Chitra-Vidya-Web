<?php

namespace App\Http\Requests\Category;

use App\Enums\CategoryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role->canPublishDirectly();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:100', 'unique:categories,slug'],
            'type' => ['required', Rule::enum(CategoryType::class)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 80 karakter.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
            'type.required' => 'Tipe kategori (berita atau majalah) wajib dipilih.',
        ];
    }
}
