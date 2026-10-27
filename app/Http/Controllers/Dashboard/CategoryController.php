<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\Category\DeleteCategoryAction;
use App\Actions\Category\SaveCategoryAction;
use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Category::class);

        $type = $request->input('type', CategoryType::Berita->value);
        $categories = Category::where('type', $type)
            ->withCount(['articles', 'magazines'])
            ->orderBy('sort_order')
            ->get();

        return view('dashboard.categories.index', compact('categories', 'type'));
    }

    public function store(StoreCategoryRequest $request, SaveCategoryAction $action): RedirectResponse
    {
        $this->authorize('create', Category::class);

        $action->execute($request->user(), $request->validated());

        return back()->with('status', 'Kategori baru berhasil ditambahkan.');
    }

    public function update(UpdateCategoryRequest $request, Category $category, SaveCategoryAction $action): RedirectResponse
    {
        $this->authorize('update', $category);

        $action->execute($request->user(), $request->validated(), $category);

        return back()->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category, DeleteCategoryAction $action): RedirectResponse
    {
        $this->authorize('delete', $category);

        $action->execute(auth()->user(), $category);

        return back()->with('status', 'Kategori berhasil dihapus.');
    }
}
