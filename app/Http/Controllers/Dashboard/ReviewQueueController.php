<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\Article\ApproveArticleAction;
use App\Actions\Article\RejectArticleAction;
use App\Actions\Article\RequestRevisionAction;
use App\Actions\Magazine\ApproveMagazineAction;
use App\Actions\Magazine\RejectMagazineAction;
use App\Actions\Magazine\RequestRevisionMagazineAction;
use App\Actions\Review\TransferPublisherAction;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Article\ReviewArticleRequest;
use App\Http\Requests\Magazine\ReviewMagazineRequest;
use App\Http\Requests\Review\TransferPublisherRequest;
use App\Models\Article;
use App\Models\Magazine;
use App\Models\Publisher;
use App\Services\PdfProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewQueueController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $articlesQuery = Article::with(['user', 'category', 'publisher'])
            ->where('status', ContentStatus::Pending)
            ->oldest('updated_at');

        $magazinesQuery = Magazine::with(['user', 'category', 'publisher'])
            ->where('status', ContentStatus::Pending)
            ->oldest('updated_at');

        // PRD 1.4: Editor only sees assigned publishers. Admin sees all (including publishers without editors).
        if ($user->isEditor()) {
            $assignedPublisherIds = $user->publishers()->pluck('publishers.id')->toArray();
            $articlesQuery->whereIn('publisher_id', $assignedPublisherIds);
            $magazinesQuery->whereIn('publisher_id', $assignedPublisherIds);
        }

        $pendingArticles = $articlesQuery->paginate(10, ['*'], 'articles_page');
        $pendingMagazines = $magazinesQuery->paginate(10, ['*'], 'magazines_page');

        return view('dashboard.review.index', compact('pendingArticles', 'pendingMagazines'));
    }

    public function showArticle(Article $article): View
    {
        $this->authorize('review', $article);

        $article->load(['user', 'category', 'publisher']);
        $reviewLogs = $article->reviewLogs()->with('actor')->latest('created_at')->get();
        $publishers = Publisher::active()->orderBy('sort_order')->get();

        return view('dashboard.review.article', compact('article', 'reviewLogs', 'publishers'));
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

    public function transferArticle(
        TransferPublisherRequest $request,
        Article $article,
        TransferPublisherAction $action
    ): RedirectResponse {
        $this->authorize('transferPublisher', $article);

        $newPublisher = Publisher::findOrFail($request->validated('publisher_id'));
        $action->execute($article, $request->user(), $newPublisher, $request->validated('note'));

        return redirect()->route('dashboard.review.index')
            ->with('status', "Kiriman artikel berhasil dipindahkan ke penerbit {$newPublisher->name}.");
    }

    public function showMagazine(Magazine $magazine, PdfProcessor $pdfProcessor): View
    {
        $this->authorize('review', $magazine);

        $magazine->load(['user', 'category', 'publisher']);
        $reviewLogs = $magazine->reviewLogs()->with('actor')->latest('created_at')->get();
        $pages = $pdfProcessor->getPageUrls($magazine);
        $publishers = Publisher::active()->orderBy('sort_order')->get();

        return view('dashboard.review.magazine', compact('magazine', 'reviewLogs', 'pages', 'publishers'));
    }

    public function reviewMagazine(
        ReviewMagazineRequest $request,
        Magazine $magazine,
        ApproveMagazineAction $approveAction,
        RequestRevisionMagazineAction $revisionAction,
        RejectMagazineAction $rejectAction
    ): RedirectResponse {
        $this->authorize('review', $magazine);

        $reviewer = $request->user();
        $action = $request->input('action');
        $note = $request->input('note');

        if ($action === 'approve') {
            $approveAction->execute($reviewer, $magazine, $note);
            $message = 'Majalah berhasil disetujui dan diterbitkan.';
        } elseif ($action === 'revision') {
            $revisionAction->execute($reviewer, $magazine, $note);
            $message = 'Permintaan revisi majalah berhasil dikirimkan ke penulis.';
        } elseif ($action === 'reject') {
            $rejectAction->execute($reviewer, $magazine, $note);
            $message = 'Kiriman majalah telah ditolak dengan catatan.';
        } else {
            abort(400);
        }

        return redirect()->route('dashboard.review.index')->with('status', $message);
    }

    public function transferMagazine(
        TransferPublisherRequest $request,
        Magazine $magazine,
        TransferPublisherAction $action
    ): RedirectResponse {
        $this->authorize('transferPublisher', $magazine);

        $newPublisher = Publisher::findOrFail($request->validated('publisher_id'));
        $action->execute($magazine, $request->user(), $newPublisher, $request->validated('note'));

        return redirect()->route('dashboard.review.index')
            ->with('status', "Kiriman majalah berhasil dipindahkan ke penerbit {$newPublisher->name}.");
    }
}
