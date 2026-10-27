<?php

namespace App\Enums;

enum UserRole: string
{
    case Kontributor = 'kontributor';
    case Editor = 'editor';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Kontributor => 'Kontributor',
            self::Editor => 'Editor',
            self::Admin => 'Administrator',
        };
    }

    public function isKontributor(): bool
    {
        return $this === self::Kontributor;
    }

    public function isEditor(): bool
    {
        return $this === self::Editor;
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }

    public function canPublishDirectly(): bool
    {
        return in_array($this, [self::Editor, self::Admin]);
    }

    public function canManageUsers(): bool
    {
        return $this === self::Admin;
    }
}
