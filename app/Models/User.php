<?php

namespace App\Models;

use App\Enums\AccountType;
use App\Enums\ContentStatus;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'tipe_akun',
        'kelas_atau_mapel',
        'is_active',
        'email_verified_at',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'tipe_akun' => AccountType::class,
            'is_active' => 'boolean',
        ];
    }

    public function hasEnabledTwoFactor(): bool
    {
        return ! empty($this->two_factor_secret) && ! is_null($this->two_factor_confirmed_at);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function magazines(): HasMany
    {
        return $this->hasMany(Magazine::class);
    }

    public function mediaFiles(): HasMany
    {
        return $this->hasMany(MediaFile::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function reviewLogs(): HasMany
    {
        return $this->hasMany(ReviewLog::class, 'actor_id');
    }

    public function publishers(): BelongsToMany
    {
        return $this->belongsToMany(Publisher::class, 'publisher_user')->withTimestamps();
    }

    public function canManagePublisher(Publisher|int $publisher): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (! $this->isEditor()) {
            return false;
        }

        $publisherId = $publisher instanceof Publisher ? $publisher->id : $publisher;

        return $this->publishers()->where('publishers.id', $publisherId)->exists();
    }

    public function isKontributor(): bool
    {
        return $this->role === UserRole::Kontributor;
    }

    public function isEditor(): bool
    {
        return $this->role === UserRole::Editor;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function pendingArticlesCount(): int
    {
        return $this->articles()->where('status', ContentStatus::Pending->value)->count();
    }

    public function pendingMagazinesCount(): int
    {
        return $this->magazines()->where('status', ContentStatus::Pending->value)->count();
    }

    public function canSubmitArticle(): bool
    {
        if ($this->role->canPublishDirectly()) {
            return true;
        }

        return $this->pendingArticlesCount() < 3;
    }

    public function canSubmitMagazine(): bool
    {
        if ($this->role->canPublishDirectly()) {
            return true;
        }

        return $this->pendingMagazinesCount() < 1;
    }
}
