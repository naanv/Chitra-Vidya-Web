<?php

namespace App\Http\Requests\Article;

use App\Enums\ContentStatus;
use App\Models\Publisher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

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
            'featured_image' => [$hasExistingImage ? 'nullable' : 'required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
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
            $article = $this->route('article');
            $isDraft = $this->input('action') === 'draft';

            if (! $isDraft && ! $this->filled('publisher_id') && ! $this->filled('publisher') && ! $article?->publisher_id) {
                $validator->errors()->add('publisher_id', 'Penerbit berita wajib dipilih.');
            }

            if ($this->filled('publisher')) {
                $val = $this->input('publisher');
                $val = is_object($val) && property_exists($val, 'value') ? $val->value : $val;
                if (! Publisher::where('id', $val)->orWhere('slug', $val)->exists()) {
                    $validator->errors()->add('publisher', 'Penerbit yang dipilih tidak valid.');
                }
            }

            // Check locked publisher for non-draft articles
            if ($article && $this->user()?->isKontributor()) {
                $newPubId = $this->input('publisher_id');
                if (! $newPubId && $this->filled('publisher')) {
                    $val = $this->input('publisher');
                    $val = is_object($val) && property_exists($val, 'value') ? $val->value : $val;
                    $newPubId = is_numeric($val) ? (int) $val : Publisher::where('slug', $val)->value('id');
                }

                if ($newPubId && (int) $newPubId !== (int) $article->publisher_id) {
                    if (in_array($article->status, [ContentStatus::Pending, ContentStatus::Published])) {
                        $validator->errors()->add('publisher_id', 'Penerbit dikunci setelah kiriman dikirim. Tarik ke draf terlebih dahulu untuk mengubah penerbit tujuan.');
                    }
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.min' => 'Judul berita minimal 3 karakter.',
            'category_id.required' => 'Kategori berita wajib dipilih untuk pengiriman.',
            'excerpt.required' => 'Ringkasan / cuplikan berita wajib diisi.',
            'excerpt.min' => 'Ringkasan berita minimal 10 karakter.',
            'body.required' => 'Isi berita lengkap wajib diisi.',
            'body.min' => 'Isi berita terlalu pendek (minimal 20 karakter teks).',
            'featured_image.required' => 'Gambar sampul utama berita wajib diunggah.',
            'originality_confirmed.required' => 'Anda wajib mengonfirmasi orisinalitas tulisan sebelum mengirim.',
            'originality_confirmed.accepted' => 'Anda wajib mencentang persetujuan orisinalitas karya.',
        ];
    }
}
