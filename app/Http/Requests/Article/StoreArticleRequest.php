<?php

namespace App\Http\Requests\Article;

use App\Models\Publisher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $isDraft = $this->input('action') === 'draft';

        if ($isDraft) {
            return [
                'action' => ['required', 'string', 'in:draft,submit,publish'],
                'title' => ['required', 'string', 'min:3', 'max:150'],
                'category_id' => ['nullable', 'exists:categories,id'],
                'publisher_id' => ['nullable', 'exists:publishers,id'],
                'publisher' => ['nullable'],
                'excerpt' => ['nullable', 'string', 'max:500'],
                'body' => ['nullable', 'string'],
                'featured_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
                'featured_alt' => ['nullable', 'string', 'max:200'],
                'featured_credit' => ['nullable', 'string', 'max:200'],
                'sources' => ['nullable', 'string'],
            ];
        }

        return [
            'action' => ['required', 'string', 'in:draft,submit,publish'],
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'publisher' => ['nullable'],
            'excerpt' => ['required', 'string', 'min:10', 'max:500'],
            'body' => ['required', 'string', 'min:20'],
            'featured_image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'featured_alt' => ['required', 'string', 'max:200'],
            'featured_credit' => ['nullable', 'string', 'max:200'],
            'sources' => ['nullable', 'string'],
            'originality_confirmed' => ['required', 'accepted'],
            'is_pinned' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $isDraft = $this->input('action') === 'draft';
            if (! $isDraft && ! $this->filled('publisher_id') && ! $this->filled('publisher')) {
                $validator->errors()->add('publisher_id', 'Penerbit berita wajib dipilih.');
                $validator->errors()->add('publisher', 'Penerbit berita wajib dipilih.');
            }

            if ($this->filled('publisher')) {
                $val = $this->input('publisher');
                $val = is_object($val) && property_exists($val, 'value') ? $val->value : $val;
                if (! Publisher::where('id', $val)->orWhere('slug', $val)->exists()) {
                    $validator->errors()->add('publisher', 'Penerbit yang dipilih tidak valid.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.min' => 'Judul berita minimal 3 karakter.',
            'title.max' => 'Judul berita maksimal 150 karakter.',
            'category_id.required' => 'Kategori berita wajib dipilih untuk pengiriman.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'publisher_id.required' => 'Penerbit berita wajib dipilih.',
            'publisher_id.exists' => 'Penerbit yang dipilih tidak valid.',
            'excerpt.required' => 'Ringkasan / cuplikan berita wajib diisi.',
            'excerpt.min' => 'Ringkasan berita minimal 10 karakter.',
            'excerpt.max' => 'Ringkasan berita maksimal 500 karakter.',
            'body.required' => 'Isi berita lengkap wajib diisi.',
            'body.min' => 'Isi berita terlalu pendek (minimal 20 karakter teks).',
            'featured_image.required' => 'Gambar sampul utama berita wajib diunggah.',
            'featured_image.image' => 'Berkas sampul harus berupa gambar valid.',
            'featured_image.mimes' => 'Format sampul harus JPG, PNG, atau WebP.',
            'featured_image.max' => 'Ukuran gambar sampul maksimal 5 MB.',
            'featured_alt.required' => 'Deskripsi teks alternatif gambar (Alt) wajib diisi untuk aksesibilitas.',
            'originality_confirmed.required' => 'Anda wajib mengonfirmasi orisinalitas tulisan sebelum mengirim.',
            'originality_confirmed.accepted' => 'Anda wajib mencentang persetujuan orisinalitas karya.',
        ];
    }
}
