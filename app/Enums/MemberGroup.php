<?php

namespace App\Enums;

enum MemberGroup: string
{
    case Guru = 'guru';
    case Osis = 'osis';
    case Jurnalistik = 'jurnalistik';
    case Founder = 'founder';

    public function label(): string
    {
        return match ($this) {
            self::Guru => 'Dewan Guru',
            self::Osis => 'Pengurus OSIS',
            self::Jurnalistik => 'Tim Jurnalistik',
            self::Founder => 'Pendiri / Founder',
        };
    }
}
