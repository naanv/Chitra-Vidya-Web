<?php

namespace App\Models;

use App\Enums\MemberGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Model
{
    protected $fillable = [
        'period_id',
        'unit_id',
        'group',
        'nickname',
        'full_name',
        'photo',
        'subject_or_position',
        'role_title',
        'founder_batch',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'group' => MemberGroup::class,
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class, 'period_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(MemberUnit::class, 'unit_id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    public function scopeByGroup(Builder $query, MemberGroup|string $group): Builder
    {
        $val = $group instanceof MemberGroup ? $group->value : $group;

        return $query->where('group', $val);
    }
}
