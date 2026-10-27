<?php

namespace App\Http\Controllers\Public;

use App\Enums\CategoryType;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Magazine;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $siteName = SiteSetting::get('site_name', 'Chitra Vidya');
        $schoolName = SiteSetting::get('school_name', 'SMK Pariwisata Triatma Jaya Badung');
        $publisherName = SiteSetting::get('publisher_name', 'Ekstrakurikuler Jurnalistik dan OSIS TJ STAR');

        // Pinned article or latest published article
        $pinnedArticle = Article::published()
            ->with(['category', 'user'])
            ->pinned()
            ->latest('published_at')
            ->first();

        // If no pinned, pick the latest published
        if (! $pinnedArticle) {
            $pinnedArticle = Article::published()
                ->with(['category', 'user'])
                ->latest('published_at')
                ->first();
        }

        // Latest news (excluding the pinned one)
        $latestArticles = Article::published()
            ->with(['category', 'user'])
            ->when($pinnedArticle, fn ($q) => $q->where('id', '!=', $pinnedArticle->id))
            ->latest('published_at')
            ->take(6)
            ->get();

        // Categories with latest articles count
        $categories = Category::where('type', CategoryType::Berita)
            ->whereHas('articles', fn ($q) => $q->where('status', ContentStatus::Published->value))
            ->withCount(['articles' => fn ($q) => $q->where('status', ContentStatus::Published->value)])
            ->orderBy('sort_order')
            ->take(5)
            ->get();

        // Latest published magazines
        $latestMagazines = Magazine::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('welcome', compact(
            'siteName',
            'schoolName',
            'publisherName',
            'pinnedArticle',
            'latestArticles',
            'categories',
            'latestMagazines'
        ));
    }
}
