<?php

namespace App\Enums;

enum ContentStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case RevisionRequested = 'revision_requested';
    case Rejected = 'rejected';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Pending => 'Menunggu Review',
            self::RevisionRequested => 'Perlu Revisi',
            self::Rejected => 'Ditolak',
            self::Published => 'Terbit',
            self::Archived => 'Diarsipkan',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-700 border-slate-300',
            self::Pending => 'bg-amber-100 text-amber-800 border-amber-300',
            self::RevisionRequested => 'bg-orange-100 text-orange-800 border-orange-300',
            self::Rejected => 'bg-rose-100 text-rose-800 border-rose-300',
            self::Published => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            self::Archived => 'bg-zinc-100 text-zinc-700 border-zinc-300',
        };
    }

    public function isPublic(): bool
    {
        return $this === self::Published;
    }
}
