<?php

namespace App\Http\Requests\Article;

use App\Enums\Publisher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
                'publisher' => ['nullable', Rule::enum(Publisher::class)],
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
            'publisher' => ['required', Rule::enum(Publisher::class)],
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

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.min' => 'Judul berita minimal 3 karakter.',
            'title.max' => 'Judul berita maksimal 150 karakter.',
            'category_id.required' => 'Kategori berita wajib dipilih untuk pengiriman.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'publisher.required' => 'Penerbit berita wajib dipilih (Jurnalistik atau OSIS).',
            'excerpt.required' => 'Ringkasan / cuplikan berita wajib diisi.',
            'excerpt.min' => 'Ringkasan berita minimal 10 karakter.',
            'body.required' => 'Isi berita wajib diisi.',
            'body.min' => 'Isi berita minimal 20 karakter.',
            'featured_image.required' => 'Gambar unggulan berita wajib diunggah.',
            'featured_image.image' => 'Berkas harus berupa gambar valid.',
            'featured_image.mimes' => 'Format gambar yang didukung: JPG, PNG, atau WebP.',
            'featured_image.max' => 'Ukuran gambar maksimal 5 MB.',
            'featured_alt.required' => 'Teks alternatif (alt) gambar wajib diisi demi aksesibilitas pembaca.',
            'originality_confirmed.required' => 'Anda wajib mengonfirmasi keaslian dan orisinalitas karya.',
            'originality_confirmed.accepted' => 'Anda wajib mencentang konfirmasi keaslian karya.',
        ];
    }
}
