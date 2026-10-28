<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\Magazine\PublishMagazineDirectlyAction;
use App\Actions\Magazine\RetractMagazineAction;
use App\Actions\Magazine\SaveMagazineDraftAction;
use App\Actions\Magazine\SubmitMagazineAction;
use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Magazine\StoreMagazineRequest;
use App\Http\Requests\Magazine\UpdateMagazineRequest;
use App\Models\Category;
use App\Models\Magazine;
use App\Models\Publisher;
use App\Services\PdfProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MagazineController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Magazine::class);

        $user = $request->user();
        $query = Magazine::with(['category', 'user', 'publisher']);

        // Contributors only see their own magazines; Editors see their own + assigned publishers' magazines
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
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('publisher')) {
            $pubVal = $request->input('publisher');
            $query->whereHas('publisher', function ($q) use ($pubVal) {
                $q->where('slug', $pubVal)->orWhere('id', $pubVal);
            });
        }

        if ($request->filled('q')) {
            $search = '%'.$request->input('q').'%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('edition', 'like', $search);
            });
        }

        $magazines = $query->latest()->paginate(10)->withQueryString();
        $publishers = Publisher::active()->orderBy('sort_order')->get();

        return view('dashboard.magazines.index', compact('magazines', 'publishers'));
    }

    public function create(): View
    {
        $this->authorize('create', Magazine::class);

        $categories = Category::where('type', CategoryType::Majalah)->orderBy('sort_order')->get();
        $publishers = Publisher::active()->orderBy('sort_order')->get();

        return view('dashboard.magazines.create', compact('categories', 'publishers'));
    }

    public function store(
        StoreMagazineRequest $request,
        SaveMagazineDraftAction $saveDraftAction,
        SubmitMagazineAction $submitAction,
        PublishMagazineDirectlyAction $publishAction
    ): RedirectResponse {
        $this->authorize('create', Magazine::class);

        $user = $request->user();
        $action = $request->input('action', 'draft');
        $data = $request->validated();

        if ($action === 'draft') {
            $magazine = $saveDraftAction->execute($user, $data);

            return redirect()->route('dashboard.magazines.edit', $magazine)
                ->with('status', 'Draf majalah berhasil disimpan.');
        }

        if ($action === 'submit') {
            $submitAction->execute($user, $data);

            return redirect()->route('dashboard.magazines.index')
                ->with('status', 'Majalah berhasil dikirimkan ke antrean peninjauan redaksi.');
        }

        // Direct publish for editor / admin
        if ($action === 'publish') {
            abort_unless($user->isEditor() || $user->isAdmin(), 403, 'Hanya editor dan admin yang dapat menerbitkan langsung.');
            $publishAction->execute($user, $data);

            return redirect()->route('dashboard.magazines.index')
                ->with('status', 'Majalah berhasil diterbitkan ke publik.');
        }

        return redirect()->route('dashboard.magazines.index');
    }

    public function edit(Magazine $magazine): View
    {
        $this->authorize('update', $magazine);

        $categories = Category::where('type', CategoryType::Majalah)->orderBy('sort_order')->get();
        $publishers = Publisher::active()->orderBy('sort_order')->get();

        return view('dashboard.magazines.edit', compact('magazine', 'categories', 'publishers'));
    }

    public function update(
        UpdateMagazineRequest $request,
        Magazine $magazine,
        SaveMagazineDraftAction $saveDraftAction,
        SubmitMagazineAction $submitAction,
        PublishMagazineDirectlyAction $publishAction
    ): RedirectResponse {
        $this->authorize('update', $magazine);

        $user = $request->user();
        $action = $request->input('action', 'draft');
        $data = $request->validated();

        if ($action === 'draft') {
            $saveDraftAction->execute($user, $data, $magazine);

            return redirect()->route('dashboard.magazines.edit', $magazine)
                ->with('status', 'Draf majalah berhasil diperbarui.');
        }

        if ($action === 'submit') {
            $submitAction->execute($user, $data, $magazine);

            return redirect()->route('dashboard.magazines.index')
                ->with('status', 'Majalah berhasil diajukan kembali ke redaksi.');
        }

        if ($action === 'publish') {
            abort_unless($user->isEditor() || $user->isAdmin(), 403, 'Hanya editor dan admin yang dapat menerbitkan langsung.');
            $publishAction->execute($user, $data, $magazine);

            return redirect()->route('dashboard.magazines.index')
                ->with('status', 'Majalah berhasil diterbitkan ke publik.');
        }

        return redirect()->route('dashboard.magazines.index');
    }

    public function destroy(Magazine $magazine): RedirectResponse
    {
        $this->authorize('delete', $magazine);

        $magazine->delete();

        return redirect()->route('dashboard.magazines.index')
            ->with('status', 'Majalah berhasil dihapus.');
    }

    public function retract(Magazine $magazine, RetractMagazineAction $action): RedirectResponse
    {
        $this->authorize('retract', $magazine);

        $action->execute(request()->user(), $magazine);

        return redirect()->route('dashboard.magazines.index')
            ->with('status', 'Kiriman majalah ditarik kembali ke draf.');
    }

    /**
     * Preview private converted WebP page for author/editor before published.
     */
    public function previewPage(Magazine $magazine, int $page): BinaryFileResponse
    {
        $this->authorize('view', $magazine);

        $relativePath = "magazines/{$magazine->id}/pages/page-{$page}.webp";
        $mime = 'image/webp';
        if (! Storage::disk('private')->exists($relativePath)) {
            $relativePath = "magazines/{$magazine->id}/pages/page-{$page}.jpg";
            $mime = 'image/jpeg';
        }

        if (! Storage::disk('private')->exists($relativePath)) {
            abort(404, 'Halaman majalah tidak ditemukan.');
        }

        $fullPath = Storage::disk('private')->path($relativePath);

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /**
     * Reprocess PDF to WebP flipbook pages manually.
     */
    public function reprocess(Magazine $magazine, PdfProcessor $pdfProcessor): RedirectResponse
    {
        $this->authorize('update', $magazine);

        if (empty($magazine->pdf_path)) {
            return back()->with('error', 'Berkas PDF majalah belum diunggah.');
        }

        if (! $pdfProcessor->isPopplerInstalled()) {
            return back()->with('error', 'Utilitas poppler-utils (pdftoppm) belum terpasang di server. Silakan pasang paket melalui terminal: sudo apt update && sudo apt install -y poppler-utils');
        }

        $pages = $pdfProcessor->convert($magazine);

        if ($magazine->status->value === 'published') {
            $pdfProcessor->publishPages($magazine);
        }

        if (empty($pages)) {
            return back()->with('error', 'Gagal mengonversi berkas PDF majalah. Silakan periksa kembali berkas naskah.');
        }

        return back()->with('status', "Berhasil mengonversi ulang {$magazine->page_count} lembar halaman flipbook.");
    }
}
