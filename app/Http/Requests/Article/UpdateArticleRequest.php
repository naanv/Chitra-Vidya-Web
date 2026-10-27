<?php

namespace App\Http\Requests\Article;

use App\Enums\Publisher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $isDraft = $this->input('action') === 'draft';
        $article = $this->route('article');
        $hasExistingImage = $article && $article->featured_image;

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
            'featured_image' => [$hasExistingImage ? 'nullable' : 'required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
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
            'category_id.required' => 'Kategori berita wajib dipilih untuk pengiriman.',
            'excerpt.required' => 'Ringkasan / cuplikan berita wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
            'featured_image.required' => 'Gambar unggulan berita wajib diunggah.',
            'featured_alt.required' => 'Teks alternatif (alt) gambar wajib diisi demi aksesibilitas pembaca.',
            'originality_confirmed.accepted' => 'Anda wajib mencentang konfirmasi keaslian karya.',
        ];
    }
}
