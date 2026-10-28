<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\ConversionStatus;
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
        'publisher_id',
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

    protected static function booted(): void
    {
        static::creating(function (Magazine $magazine) {
            if (empty($magazine->publisher_id)) {
                $magazine->publisher_id = Publisher::where('slug', 'umum')->value('id') ?? Publisher::value('id') ?? 1;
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

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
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
