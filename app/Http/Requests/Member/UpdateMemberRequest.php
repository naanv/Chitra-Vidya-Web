<?php

namespace App\Http\Requests\Member;

use App\Enums\MemberGroup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $group = $this->input('group');

        $rules = [
            'group' => ['required', Rule::enum(MemberGroup::class)],
            'nickname' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_visible' => ['nullable', 'boolean'],
            'subject_or_position' => ['nullable', 'string', 'max:100'],
            'role_title' => ['nullable', 'string', 'max:100'],
            'founder_batch' => ['nullable', 'string', 'max:50'],
            'period_id' => ['nullable', 'exists:academic_periods,id'],
            'unit_id' => ['nullable', 'exists:member_units,id'],
        ];

        if ($group === MemberGroup::Guru->value) {
            $rules['subject_or_position'] = ['required', 'string', 'max:100'];
        } elseif (in_array($group, [MemberGroup::Osis->value, MemberGroup::Jurnalistik->value])) {
            $rules['period_id'] = ['required', 'exists:academic_periods,id'];
            $rules['role_title'] = ['required', 'string', 'max:100'];
        } elseif ($group === MemberGroup::Founder->value) {
            $rules['role_title'] = ['required', 'string', 'max:100'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'group.required' => 'Kelompok anggota wajib dipilih.',
            'nickname.required' => 'Nama panggilan anggota wajib diisi.',
            'full_name.required' => 'Nama lengkap beserta gelar wajib diisi.',
            'photo.image' => 'Berkas foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'subject_or_position.required' => 'Mata pelajaran atau jabatan guru wajib diisi.',
            'period_id.required' => 'Periode kepengurusan wajib dipilih untuk OSIS dan Jurnalistik.',
            'role_title.required' => 'Jabatan atau peran anggota wajib diisi.',
        ];
    }
}
