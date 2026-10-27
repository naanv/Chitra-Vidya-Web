<?php

namespace App\Http\Requests\Period;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $period = $this->route('period');

        return [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('academic_periods', 'name')->ignore($period->id),
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama periode wajib diisi (contoh: 2026/2027).',
            'name.unique' => 'Periode kepengurusan ini sudah terdaftar.',
        ];
    }
}
