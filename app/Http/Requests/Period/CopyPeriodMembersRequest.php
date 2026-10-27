<?php

namespace App\Http\Requests\Period;

use Illuminate\Foundation\Http\FormRequest;

class CopyPeriodMembersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'source_period_id' => ['required', 'exists:academic_periods,id', 'different:target_period_id'],
            'target_period_id' => ['required', 'exists:academic_periods,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'source_period_id.required' => 'Periode asal wajib dipilih.',
            'source_period_id.different' => 'Periode asal tidak boleh sama dengan periode tujuan.',
            'target_period_id.required' => 'Periode tujuan wajib dipilih.',
        ];
    }
}
