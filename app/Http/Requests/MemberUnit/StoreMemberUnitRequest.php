<?php

namespace App\Http\Requests\MemberUnit;

use App\Enums\UnitGroup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMemberUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'group' => ['required', Rule::enum(UnitGroup::class)],
            'number' => ['required', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'group.required' => 'Kelompok unit wajib dipilih (OSIS atau Jurnalistik).',
            'number.required' => 'Nomor bidang/divisi wajib diisi.',
            'name.required' => 'Nama bidang/divisi wajib diisi.',
        ];
    }
}
