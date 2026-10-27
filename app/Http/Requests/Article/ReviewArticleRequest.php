<?php

namespace App\Http\Requests\Article;

use Illuminate\Foundation\Http\FormRequest;

class ReviewArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role->canPublishDirectly();
    }

    public function rules(): array
    {
        $decision = $this->input('decision');

        return [
            'decision' => ['required', 'string', 'in:approve,revision,reject'],
            'note' => [
                in_array($decision, ['revision', 'reject']) ? 'required' : 'nullable',
                'string',
                'min:5',
            ],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.required' => 'Keputusan review wajib dipilih.',
            'decision.in' => 'Keputusan review tidak valid.',
            'note.required' => 'Catatan koreksi / alasan penolakan wajib diisi untuk penulis.',
            'note.min' => 'Catatan minimal 5 karakter.',
        ];
    }
}
