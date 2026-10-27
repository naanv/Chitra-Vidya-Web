<?php

namespace App\Enums;

enum AccountType: string
{
    case Siswa = 'siswa';
    case Guru = 'guru';

    public function label(): string
    {
        return match ($this) {
            self::Siswa => 'Siswa',
            self::Guru => 'Guru / Tenaga Pendidik',
        };
    }
}
