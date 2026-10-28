<?php

namespace App\Http\Requests\User;

use App\Enums\AccountType;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', User::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:190', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::enum(UserRole::class)],
            'tipe_akun' => ['required', Rule::enum(AccountType::class)],
            'kelas_atau_mapel' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama pengguna wajib diisi.',
            'name.max' => 'Nama pengguna maksimal 120 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'role.required' => 'Peran pengguna wajib dipilih.',
            'role.Illuminate\Validation\Rules\Enum' => 'Peran pengguna yang dipilih tidak valid.',
            'tipe_akun.required' => 'Tipe akun (siswa atau guru) wajib dipilih.',
            'tipe_akun.Illuminate\Validation\Rules\Enum' => 'Tipe akun yang dipilih tidak valid.',
            'kelas_atau_mapel.max' => 'Kelas atau mata pelajaran maksimal 120 karakter.',
        ];
    }
}
