<?php

namespace App\Http\Controllers\Public;

use App\Enums\CategoryType;
use App\Enums\ContentStatus;
use App\Enums\Publisher;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Article::published()->with(['category', 'user']);

        // Filter: Category
        $selectedCategory = null;
        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $selectedCategory = Category::where('slug', $categorySlug)->first();
            if ($selectedCategory) {
                $query->where('category_id', $selectedCategory->id);
            }
        }

        // Filter: Publisher (jurnalistik or osis)
        $selectedPublisher = null;
        if ($request->filled('publisher') && in_array($request->publisher, ['jurnalistik', 'osis'])) {
            $selectedPublisher = $request->publisher;
            $query->where('publisher', $selectedPublisher);
        }

        // Search Query
        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $articles = $query->latest('published_at')->paginate(12)->withQueryString();
        $categories = Category::where('type', CategoryType::Berita)->orderBy('sort_order')->get();
        $publishers = Publisher::cases();

        return view('public.articles.index', compact(
            'articles',
            'categories',
            'selectedCategory',
            'publishers',
            'selectedPublisher'
        ));
    }

    public function show(string $slug, Request $request): View
    {
        $article = Article::with(['category', 'user', 'reviewer'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Otorisasi: jika belum published, hanya pemilik, editor, atau admin yang boleh melihat pratinjau
        $this->authorize('view', $article);

        // Increment view count if published
        if ($article->status === ContentStatus::Published) {
            $article->increment('view_count');
        }

        // Related articles from same category
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->when($article->category_id, fn ($q) => $q->where('category_id', $article->category_id))
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.articles.show', compact('article', 'relatedArticles'));
    }
}
