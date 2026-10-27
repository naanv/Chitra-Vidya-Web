<?php

namespace App\Actions\Category;

use App\Models\Category;
use App\Models\User;
use App\Services\AuditLogger;

class DeleteCategoryAction
{
    public function execute(User $actor, Category $category): void
    {
        $categoryName = $category->name;
        $category->delete();

        AuditLogger::log('category.deleted', null, ['name' => $categoryName], $actor);
    }
}
