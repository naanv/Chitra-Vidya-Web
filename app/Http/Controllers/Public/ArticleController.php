<?php

namespace App\Http\Controllers\Public;

use App\Enums\CategoryType;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Article::published()->with(['category', 'user', 'publisher']);

        // Filter: Category
        $selectedCategory = null;
        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $selectedCategory = Category::where('slug', $categorySlug)->first();
            if ($selectedCategory) {
                $query->where('category_id', $selectedCategory->id);
            }
        }

        // Filter: Publisher
        $selectedPublisher = null;
        if ($request->filled('publisher')) {
            $pub = Publisher::where('slug', $request->publisher)->first();
            if ($pub) {
                $selectedPublisher = $pub->slug;
                $query->where('publisher_id', $pub->id);
            }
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
        $publishers = Publisher::active()->orderBy('sort_order')->get();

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
        $article = Article::with(['category', 'user', 'reviewer', 'publisher'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Otorisasi: jika belum published, hanya pemilik, editor penerbit, atau admin yang boleh melihat pratinjau
        $this->authorize('view', $article);

        // Increment view count once per session
        if ($article->status === ContentStatus::Published) {
            $viewKey = 'viewed_article_'.$article->id;
            if (! session()->has($viewKey)) {
                $article->increment('view_count');
                session()->put($viewKey, true);
            }
        }

        // Related articles from same category
        $relatedArticles = Article::published()
            ->with(['publisher', 'user'])
            ->where('id', '!=', $article->id)
            ->when($article->category_id, fn ($q) => $q->where('category_id', $article->category_id))
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.articles.show', compact('article', 'relatedArticles'));
    }
}
