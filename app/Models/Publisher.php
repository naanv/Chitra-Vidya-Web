<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publisher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function magazines(): HasMany
    {
        return $this->hasMany(Magazine::class);
    }

    public function editors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'publisher_user')->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isChitraVidya(): bool
    {
        return $this->slug === 'jurnalistik' || $this->slug === 'chitra-vidya';
    }

    public function isOsis(): bool
    {
        return $this->slug === 'osis';
    }

    public function isUmum(): bool
    {
        return $this->slug === 'umum';
    }
}
