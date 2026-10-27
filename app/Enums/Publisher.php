<?php

namespace App\Enums;

enum Publisher: string
{
    case Jurnalistik = 'jurnalistik';
    case Osis = 'osis';

    public function label(): string
    {
        return match ($this) {
            self::Jurnalistik => 'Ekstrakurikuler Jurnalistik (Chitra Vidya)',
            self::Osis => 'OSIS TJ STAR',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Jurnalistik => 'Jurnalistik',
            self::Osis => 'OSIS',
        };
    }
}
