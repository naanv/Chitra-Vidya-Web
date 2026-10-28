<?php

namespace App\Http\Requests\Magazine;

use App\Enums\CategoryType;
use App\Enums\ContentStatus;
use App\Models\Publisher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateMagazineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $action = $this->input('action', 'draft');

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
                'publisher_id' => ['nullable', 'exists:publishers,id'],
                'publisher' => ['nullable'],
                'description' => ['nullable', 'string'],
                'credit' => ['nullable', 'string', 'max:255'],
                'allow_download' => ['nullable', 'boolean'],
                'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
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
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'publisher' => ['nullable'],
            'description' => ['required', 'string', 'min:20'],
            'credit' => ['nullable', 'string', 'max:255'],
            'allow_download' => ['nullable', 'boolean'],
            'originality_confirmed' => ['required', 'accepted'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $magazine = $this->route('magazine');
            $isDraft = $this->input('action', 'draft') === 'draft';

            if (! $isDraft && ! $this->filled('publisher_id') && ! $this->filled('publisher') && ! $magazine?->publisher_id) {
                $validator->errors()->add('publisher_id', 'Penerbit majalah wajib dipilih.');
            }

            if ($this->filled('publisher')) {
                $val = $this->input('publisher');
                $val = is_object($val) && property_exists($val, 'value') ? $val->value : $val;
                if (! Publisher::where('id', $val)->orWhere('slug', $val)->exists()) {
                    $validator->errors()->add('publisher', 'Penerbit yang dipilih tidak valid.');
                }
            }

            // Check locked publisher for non-draft magazines
            if ($magazine && $this->user()?->isKontributor()) {
                $newPubId = $this->input('publisher_id');
                if (! $newPubId && $this->filled('publisher')) {
                    $val = $this->input('publisher');
                    $val = is_object($val) && property_exists($val, 'value') ? $val->value : $val;
                    $newPubId = is_numeric($val) ? (int) $val : Publisher::where('slug', $val)->value('id');
                }

                if ($newPubId && (int) $newPubId !== (int) $magazine->publisher_id) {
                    if (in_array($magazine->status, [ContentStatus::Pending, ContentStatus::Published])) {
                        $validator->errors()->add('publisher_id', 'Penerbit dikunci setelah kiriman dikirim. Tarik ke draf terlebih dahulu untuk mengubah penerbit tujuan.');
                    }
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul majalah wajib diisi.',
            'title.min' => 'Judul majalah minimal 3 karakter.',
            'edition.required' => 'Edisi majalah wajib diisi (contoh: Edisi 12 / Oktober 2026).',
            'category_id.required' => 'Kategori majalah wajib dipilih.',
            'publisher_id.required' => 'Penerbit majalah wajib dipilih.',
            'publisher_id.exists' => 'Penerbit yang dipilih tidak valid.',
            'description.required' => 'Deskripsi majalah wajib diisi.',
            'description.min' => 'Deskripsi majalah minimal 20 karakter.',
            'originality_confirmed.required' => 'Pernyataan orisinalitas wajib disetujui.',
            'pdf_file.mimes' => 'Berkas harus berupa file format PDF.',
            'pdf_file.max' => 'Ukuran berkas PDF maksimal 50 MB.',
        ];
    }
}
