<?php

namespace App\Models;

use App\Enums\UnitGroup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MemberUnit extends Model
{
    protected $fillable = [
        'group',
        'number',
        'name',
    ];

    protected function casts(): array
    {
        return [
            'group' => UnitGroup::class,
            'number' => 'integer',
        ];
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'unit_id');
    }
}
