<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\ConversionStatus;
use App\Enums\Publisher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Magazine extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'reviewed_by',
        'publisher',
        'title',
        'slug',
        'edition',
        'description',
        'cover_image',
        'credit',
        'pdf_path',
        'pdf_size',
        'page_count',
        'conversion_status',
        'allow_download',
        'status',
        'correction_note',
        'originality_confirmed_at',
        'published_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'publisher' => Publisher::class,
            'conversion_status' => ConversionStatus::class,
            'status' => ContentStatus::class,
            'allow_download' => 'boolean',
            'pdf_size' => 'integer',
            'page_count' => 'integer',
            'originality_confirmed_at' => 'datetime',
            'published_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviewLogs(): MorphMany
    {
        return $this->morphMany(ReviewLog::class, 'reviewable');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ContentStatus::Published->value)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeByPublisher(Builder $query, Publisher|string $publisher): Builder
    {
        $val = $publisher instanceof Publisher ? $publisher->value : $publisher;

        return $query->where('publisher', $val);
    }
}
