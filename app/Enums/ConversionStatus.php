<?php

namespace App\Enums;

enum ConversionStatus: string
{
    case Queued = 'queued';
    case Processing = 'processing';
    case Done = 'done';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Queued => 'Dalam Antrean',
            self::Processing => 'Sedang Diproses',
            self::Done => 'Selesai',
            self::Failed => 'Gagal',
        };
    }
}
