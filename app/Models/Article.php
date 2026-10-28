<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'reviewed_by',
        'publisher_id',
        'publisher',
        'title',
        'slug',
        'excerpt',
        'body',
        'featured_image',
        'featured_alt',
        'featured_credit',
        'sources',
        'correction_note',
        'status',
        'is_pinned',
        'originality_confirmed_at',
        'published_at',
        'reviewed_at',
        'view_count',
    ];

    protected static function booted(): void
    {
        static::creating(function (Article $article) {
            if (empty($article->publisher_id)) {
                $article->publisher_id = Publisher::where('slug', 'umum')->value('id') ?? Publisher::value('id') ?? 1;
            }
        });
    }

    public function setPublisherAttribute(mixed $value): void
    {
        if (empty($value)) {
            return;
        }

        if ($value instanceof Publisher) {
            $this->attributes['publisher_id'] = $value->id;

            return;
        }

        if (is_object($value) && property_exists($value, 'value')) {
            $value = $value->value;
        }

        if (is_numeric($value)) {
            $this->attributes['publisher_id'] = (int) $value;

            return;
        }

        $pub = Publisher::where('slug', $value)->first();
        if ($pub) {
            $this->attributes['publisher_id'] = $pub->id;
        }
    }

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'is_pinned' => 'boolean',
            'originality_confirmed_at' => 'datetime',
            'published_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'view_count' => 'integer',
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

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function mediaFiles(): HasMany
    {
        return $this->hasMany(MediaFile::class);
    }

    public function reviewLogs(): MorphMany
    {
        return $this->morphMany(ReviewLog::class, 'reviewable');
    }

    public function getBodyAttribute($value): string
    {
        if (empty($value)) {
            return '';
        }

        return preg_replace('#https?://(?:localhost|127\.0\.0\.1)(?::\d+)?/storage/#i', '/storage/', $value);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ContentStatus::Published->value)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopePinned(Builder $query): Builder
    {
        return $query->where('is_pinned', true);
    }

    public function scopeByPublisher(Builder $query, Publisher|string|int $publisher): Builder
    {
        if ($publisher instanceof Publisher) {
            return $query->where('publisher_id', $publisher->id);
        }

        if (is_numeric($publisher)) {
            return $query->where('publisher_id', (int) $publisher);
        }

        return $query->whereHas('publisher', function (Builder $q) use ($publisher) {
            $q->where('slug', $publisher);
        });
    }
}
