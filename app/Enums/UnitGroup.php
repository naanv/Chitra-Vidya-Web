<?php

namespace App\Enums;

enum UnitGroup: string
{
    case Osis = 'osis';
    case Jurnalistik = 'jurnalistik';

    public function label(): string
    {
        return match ($this) {
            self::Osis => 'Bidang OSIS',
            self::Jurnalistik => 'Divisi Jurnalistik',
        };
    }
}
