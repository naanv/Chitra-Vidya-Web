<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Magazine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'my_drafts' => $user->articles()->where('status', ContentStatus::Draft->value)->count()
                + $user->magazines()->where('status', ContentStatus::Draft->value)->count(),
            'my_pending' => $user->articles()->where('status', ContentStatus::Pending->value)->count()
                + $user->magazines()->where('status', ContentStatus::Pending->value)->count(),
            'my_published' => $user->articles()->where('status', ContentStatus::Published->value)->count()
                + $user->magazines()->where('status', ContentStatus::Published->value)->count(),

            // Public / Live Content on Portal
            'published_articles' => Article::where('status', ContentStatus::Published->value)->count(),
            'published_magazines' => Magazine::where('status', ContentStatus::Published->value)->count(),
            'total_articles' => Article::count(),
            'total_magazines' => Magazine::count(),
        ];

        // Redaksi stats for Editor & Admin
        if ($user->role->canPublishDirectly()) {
            $stats['pending_review_articles'] = Article::where('status', ContentStatus::Pending->value)->count();
            $stats['pending_review_magazines'] = Magazine::where('status', ContentStatus::Pending->value)->count();
            $stats['total_users'] = User::count();
        }

        $quota = [
            'articles_pending' => $user->pendingArticlesCount(),
            'articles_max' => 3,
            'magazines_pending' => $user->pendingMagazinesCount(),
            'magazines_max' => 1,
            'can_submit_article' => $user->canSubmitArticle(),
            'can_submit_magazine' => $user->canSubmitMagazine(),
        ];

        return view('dashboard.index', compact('user', 'stats', 'quota'));
    }
}
