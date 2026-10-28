<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\Article\PublishDirectlyAction;
use App\Actions\Article\RetractArticleAction;
use App\Actions\Article\SaveArticleDraftAction;
use App\Actions\Article\SubmitArticleAction;
use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Article\StoreArticleRequest;
use App\Http\Requests\Article\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Publisher;
use App\Services\ImageProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(
        protected ImageProcessor $imageProcessor
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Article::with(['category', 'user', 'publisher']);

        // Contributors only see their own articles; Editors see their own + assigned publishers' articles
        if ($user->isKontributor()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isEditor()) {
            $assignedPublisherIds = $user->publishers()->pluck('publishers.id')->toArray();
            $query->where(function ($q) use ($user, $assignedPublisherIds) {
                $q->where('user_id', $user->id)
                    ->orWhereIn('publisher_id', $assignedPublisherIds);
            });
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('publisher')) {
            $pubVal = $request->publisher;
            $query->whereHas('publisher', function ($q) use ($pubVal) {
                $q->where('slug', $pubVal)->orWhere('id', $pubVal);
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $articles = $query->latest('updated_at')->paginate(15)->withQueryString();
        $categories = Category::where('type', CategoryType::Berita)->orderBy('sort_order')->get();
        $publishers = Publisher::active()->orderBy('sort_order')->get();

        return view('dashboard.articles.index', compact('articles', 'categories', 'publishers'));
    }

    public function create(Request $request): View
    {
        $categories = Category::where('type', CategoryType::Berita)->orderBy('sort_order')->get();
        $publishers = Publisher::active()->orderBy('sort_order')->get();

        return view('dashboard.articles.create', compact('categories', 'publishers'));
    }

    public function store(
        StoreArticleRequest $request,
        SaveArticleDraftAction $saveDraft,
        SubmitArticleAction $submitArticle,
        PublishDirectlyAction $publishDirectly
    ): RedirectResponse {
        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->imageProcessor->processAndStore(
                $request->file('featured_image'),
                'articles'
            );
        }

        $action = $data['action'];

        if ($action === 'draft') {
            $article = $saveDraft->execute($user, $data);
            $message = 'Draft berita berhasil disimpan.';
        } elseif ($action === 'submit') {
            $article = $submitArticle->execute($user, $data);
            $message = 'Berita berhasil dikirim ke antrean review redaksi.';
        } elseif ($action === 'publish' && $user->role->canPublishDirectly()) {
            $article = $publishDirectly->execute($user, $data);
            $message = 'Berita berhasil diterbitkan langsung ke portal publik.';
        } else {
            $article = $saveDraft->execute($user, $data);
            $message = 'Draft berita berhasil disimpan.';
        }

        return redirect()->route('dashboard.articles.index')->with('status', $message);
    }

    public function edit(Article $article): View
    {
        $this->authorize('update', $article);

        $categories = Category::where('type', CategoryType::Berita)->orderBy('sort_order')->get();
        $publishers = Publisher::active()->orderBy('sort_order')->get();
        $reviewLogs = $article->reviewLogs()->with('actor')->latest('created_at')->get();

        return view('dashboard.articles.edit', compact('article', 'categories', 'publishers', 'reviewLogs'));
    }

    public function update(
        UpdateArticleRequest $request,
        Article $article,
        SaveArticleDraftAction $saveDraft,
        SubmitArticleAction $submitArticle,
        PublishDirectlyAction $publishDirectly
    ): RedirectResponse {
        $this->authorize('update', $article);

        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->imageProcessor->processAndStore(
                $request->file('featured_image'),
                'articles'
            );
        }

        $action = $data['action'];

        if ($action === 'draft') {
            $saveDraft->execute($user, $data, $article);
            $message = 'Draft berita berhasil diperbarui.';
        } elseif ($action === 'submit') {
            $submitArticle->execute($user, $data, $article);
            $message = 'Perbaikan berita berhasil diajukan kembali ke editor.';
        } elseif ($action === 'publish' && $user->role->canPublishDirectly()) {
            $publishDirectly->execute($user, $data, $article);
            $message = 'Perubahan berita berhasil diterbitkan.';
        } else {
            $saveDraft->execute($user, $data, $article);
            $message = 'Draft berhasil disimpan.';
        }

        return redirect()->route('dashboard.articles.index')->with('status', $message);
    }

    public function retract(Article $article, RetractArticleAction $retractAction): RedirectResponse
    {
        $this->authorize('retract', $article);

        $retractAction->execute(auth()->user(), $article);

        return back()->with('status', 'Kiriman berita berhasil ditarik kembali ke status draft.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->authorize('delete', $article);

        $article->delete();

        return redirect()->route('dashboard.articles.index')->with('status', 'Berita berhasil dihapus.');
    }
}
