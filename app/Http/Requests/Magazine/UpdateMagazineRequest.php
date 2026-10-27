<?php

namespace App\Http\Requests\Magazine;

use App\Enums\CategoryType;
use App\Enums\Publisher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMagazineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $action = $this->input('action', 'draft');
        $magazine = $this->route('magazine');
        $hasExistingPdf = ! empty($magazine?->pdf_path);

        if ($action === 'draft') {
            return [
                'action' => ['required', 'in:draft,submit,publish'],
                'title' => ['required', 'string', 'min:3', 'max:150'],
                'edition' => ['nullable', 'string', 'max:50'],
                'category_id' => [
                    'nullable',
                    Rule::exists('categories', 'id')->where(function ($query) {
                        $query->where('type', CategoryType::Majalah->value);
                    }),
                ],
                'publisher' => ['nullable', Rule::enum(Publisher::class)],
                'description' => ['nullable', 'string'],
                'credit' => ['nullable', 'string', 'max:255'],
                'allow_download' => ['nullable', 'boolean'],
                'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:3072'],
                'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
            ];
        }

        return [
            'action' => ['required', 'in:draft,submit,publish'],
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'edition' => ['required', 'string', 'max:50'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('type', CategoryType::Majalah->value);
                }),
            ],
            'publisher' => ['required', Rule::enum(Publisher::class)],
            'description' => ['required', 'string', 'min:20'],
            'credit' => ['nullable', 'string', 'max:255'],
            'allow_download' => ['nullable', 'boolean'],
            'originality_confirmed' => $magazine?->originality_confirmed_at ? ['nullable'] : ['required', 'accepted'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:3072'],
            'pdf_file' => $hasExistingPdf ? ['nullable', 'file', 'mimes:pdf', 'max:51200'] : ['required', 'file', 'mimes:pdf', 'max:51200'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul majalah wajib diisi.',
            'title.min' => 'Judul majalah minimal 3 karakter.',
            'title.max' => 'Judul majalah maksimal 150 karakter.',
            'edition.required' => 'Edisi majalah wajib diisi (contoh: Edisi 12 / 2026).',
            'category_id.required' => 'Kategori majalah wajib dipilih.',
            'category_id.exists' => 'Kategori majalah yang dipilih tidak valid.',
            'publisher.required' => 'Penerbit majalah wajib dipilih (Jurnalistik atau OSIS).',
            'description.required' => 'Deskripsi majalah wajib diisi.',
            'description.min' => 'Deskripsi majalah minimal 20 karakter.',
            'originality_confirmed.required' => 'Pernyataan orisinalitas dan izin publikasi karya wajib disetujui.',
            'originality_confirmed.accepted' => 'Pernyataan orisinalitas dan izin publikasi karya wajib disetujui.',
            'pdf_file.required' => 'Berkas PDF majalah wajib diunggah.',
            'pdf_file.file' => 'Berkas yang diunggah harus berupa file yang valid.',
            'pdf_file.mimes' => 'Berkas majalah harus berformat PDF (.pdf).',
            'pdf_file.max' => 'Ukuran berkas PDF majalah maksimal 50 MB.',
            'cover_image.image' => 'Sampul majalah harus berupa gambar.',
            'cover_image.mimes' => 'Format sampul harus JPG, PNG, atau WebP.',
            'cover_image.max' => 'Ukuran gambar sampul maksimal 3 MB.',
        ];
    }
}
