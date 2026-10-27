<?php

namespace App\Enums;

enum CategoryType: string
{
    case Berita = 'berita';
    case Majalah = 'majalah';

    public function label(): string
    {
        return match ($this) {
            self::Berita => 'Berita',
            self::Majalah => 'Majalah',
        };
    }
}
