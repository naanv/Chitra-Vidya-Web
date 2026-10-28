<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

class TransferPublisherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'publisher_id' => ['required', 'exists:publishers,id'],
            'note' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'publisher_id.required' => 'Penerbit tujuan wajib dipilih.',
            'publisher_id.exists' => 'Penerbit tujuan tidak valid.',
            'note.required' => 'Catatan pemindahan penerbit wajib diisi.',
            'note.min' => 'Catatan pemindahan minimal 5 karakter.',
            'note.max' => 'Catatan pemindahan maksimal 500 karakter.',
        ];
    }
}
