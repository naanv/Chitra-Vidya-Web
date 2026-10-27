<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ReviewLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_id',
        'reviewable_type',
        'reviewable_id',
        'from_status',
        'to_status',
        'note',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => ContentStatus::class,
            'to_status' => ContentStatus::class,
            'created_at' => 'datetime',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function reviewable(): MorphTo
    {
        return $this->morphTo();
    }
}
