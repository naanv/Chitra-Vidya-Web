<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\Article\ApproveArticleAction;
use App\Actions\Article\RejectArticleAction;
use App\Actions\Article\RequestRevisionAction;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Article\ReviewArticleRequest;
use App\Models\Article;
use App\Models\Magazine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewQueueController extends Controller
{
    public function index(Request $request): View
    {
        $pendingArticles = Article::with(['user', 'category'])
            ->where('status', ContentStatus::Pending)
            ->latest('updated_at')
            ->paginate(10, ['*'], 'articles_page');

        $pendingMagazines = Magazine::with(['user', 'category'])
            ->where('status', ContentStatus::Pending)
            ->latest('updated_at')
            ->paginate(10, ['*'], 'magazines_page');

        return view('dashboard.review.index', compact('pendingArticles', 'pendingMagazines'));
    }

    public function showArticle(Article $article): View
    {
        $this->authorize('review', $article);

        $article->load(['user', 'category']);
        $reviewLogs = $article->reviewLogs()->with('actor')->latest('created_at')->get();

        return view('dashboard.review.article', compact('article', 'reviewLogs'));
    }

    public function reviewArticle(
        ReviewArticleRequest $request,
        Article $article,
        ApproveArticleAction $approveAction,
        RequestRevisionAction $revisionAction,
        RejectArticleAction $rejectAction
    ): RedirectResponse {
        $this->authorize('review', $article);

        $reviewer = $request->user();
        $decision = $request->decision;
        $note = $request->note;

        if ($decision === 'approve') {
            $approveAction->execute($reviewer, $article, $note, $request->published_at);
            $message = 'Artikel berhasil disetujui dan diterbitkan.';
        } elseif ($decision === 'revision') {
            $revisionAction->execute($reviewer, $article, $note);
            $message = 'Permintaan revisi berhasil dikirimkan ke penulis.';
        } elseif ($decision === 'reject') {
            $rejectAction->execute($reviewer, $article, $note);
            $message = 'Kiriman artikel telah ditolak dengan catatan.';
        } else {
            abort(400);
        }

        return redirect()->route('dashboard.review.index')->with('status', $message);
    }
}
