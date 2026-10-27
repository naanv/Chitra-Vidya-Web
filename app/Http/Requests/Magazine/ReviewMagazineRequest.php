<?php

namespace App\Http\Requests\Magazine;

use Illuminate\Foundation\Http\FormRequest;

class ReviewMagazineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isEditor() || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        $action = $this->input('action');

        $rules = [
            'action' => ['required', 'in:approve,revision,reject'],
        ];

        if (in_array($action, ['revision', 'reject'])) {
            $rules['note'] = ['required', 'string', 'min:5', 'max:1000'];
        } else {
            $rules['note'] = ['nullable', 'string', 'max:1000'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'action.required' => 'Keputusan peninjauan majalah wajib dipilih.',
            'action.in' => 'Keputusan peninjauan tidak valid.',
            'note.required' => 'Catatan peninjauan wajib diisi untuk permintaan revisi atau penolakan.',
            'note.min' => 'Catatan peninjauan minimal 5 karakter.',
            'note.max' => 'Catatan peninjauan maksimal 1000 karakter.',
        ];
    }
}
