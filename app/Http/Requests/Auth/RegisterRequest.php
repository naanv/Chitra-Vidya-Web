<?php

namespace App\Http\Requests\Auth;

use App\Enums\AccountType;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:190', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
            'tipe_akun' => ['required', Rule::enum(AccountType::class)],
            'kelas_atau_mapel' => ['nullable', 'string', 'max:120'],
            'invite_code' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $validCode = SiteSetting::get('invite_code', 'CHITRAVIDYA2026');
                    if ($value !== $validCode) {
                        $fail('Kode undangan pendaftaran tidak valid atau telah kedaluwarsa.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 120 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'tipe_akun.required' => 'Tipe akun (siswa atau guru) wajib dipilih.',
            'invite_code.required' => 'Kode undangan pendaftaran wajib diisi.',
        ];
    }
}
