<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublisherController extends Controller
{
    public function show(string $slug, Request $request): View
    {
        $publisher = Publisher::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $articlesQuery = $publisher->articles()
            ->published()
            ->with(['category', 'user']);

        if ($request->filled('category')) {
            $categorySlug = $request->input('category');
            $articlesQuery->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $articles = $articlesQuery->latest('published_at')->paginate(9, ['*'], 'articles_page')->withQueryString();

        $magazines = $publisher->magazines()
            ->published()
            ->with(['category', 'user'])
            ->latest('published_at')
            ->paginate(6, ['*'], 'magazines_page')
            ->withQueryString();

        $categories = Category::orderBy('sort_order')->get();

        return view('public.publishers.show', compact('publisher', 'articles', 'magazines', 'categories'));
    }
}
