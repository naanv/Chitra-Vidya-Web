<?php

namespace App\Actions\Category;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Str;

class SaveCategoryAction
{
    public function execute(User $actor, array $data, ?Category $category = null): Category
    {
        $name = trim($data['name']);
        $slug = Str::slug($data['slug'] ?? $name);

        $attributes = [
            'name' => $name,
            'slug' => $slug,
            'type' => $data['type'] instanceof CategoryType ? $data['type'] : CategoryType::from($data['type']),
            'sort_order' => $data['sort_order'] ?? 0,
        ];

        if ($category) {
            $category->update($attributes);
            $action = 'category.updated';
        } else {
            $category = Category::create($attributes);
            $action = 'category.created';
        }

        AuditLogger::log($action, $category, ['name' => $category->name], $actor);

        return $category;
    }
}
