<?php

namespace App\Http\Controllers\Public;

use App\Enums\CategoryType;
use App\Enums\Publisher;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Magazine;
use App\Services\PdfProcessor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MagazineController extends Controller
{
    public function index(Request $request): View
    {
        $query = Magazine::published()->with(['category', 'user']);

        // Filter by publisher
        if ($request->filled('publisher') && Publisher::tryFrom($request->input('publisher'))) {
            $query->byPublisher($request->input('publisher'));
        }

        // Filter by category
        if ($request->filled('kategori')) {
            $categorySlug = $request->input('kategori');
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        // Search by title or edition
        if ($request->filled('q')) {
            $search = '%'.$request->input('q').'%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('edition', 'like', $search)
                    ->orWhere('description', 'like', $search);
            });
        }

        $magazines = $query->latest('published_at')->paginate(9)->withQueryString();
        $categories = Category::where('type', CategoryType::Majalah)->orderBy('sort_order')->get();

        return view('public.magazines.index', compact('magazines', 'categories'));
    }

    public function show(string $slug, PdfProcessor $pdfProcessor): View
    {
        $magazine = Magazine::where('slug', $slug)
            ->with(['category', 'user', 'reviewLogs.actor'])
            ->firstOrFail();

        $this->authorize('view', $magazine);

        $pages = $pdfProcessor->getPageUrls($magazine);

        // Other published magazines
        $relatedMagazines = Magazine::published()
            ->where('id', '!=', $magazine->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.magazines.show', compact('magazine', 'pages', 'relatedMagazines'));
    }

    /**
     * Download original magazine PDF securely via X-Accel-Redirect.
     */
    public function download(string $slug): Response|StreamedResponse
    {
        $magazine = Magazine::where('slug', $slug)->firstOrFail();

        $this->authorize('download', $magazine);

        $pdfRelativePath = $magazine->pdf_path;
        if (empty($pdfRelativePath) || ! Storage::disk('private')->exists($pdfRelativePath)) {
            abort(404, 'Berkas PDF majalah tidak ditemukan di penyimpanan server.');
        }

        $filename = Str::slug($magazine->title).'.pdf';
        $fullPath = Storage::disk('private')->path($pdfRelativePath);

        // Production Nginx X-Accel-Redirect support
        $serverSoftware = request()->server('SERVER_SOFTWARE', '');
        $isNginx = str_contains(strtolower($serverSoftware), 'nginx');

        if ($isNginx && ! app()->environment('testing')) {
            $internalUri = '/internal-private-magazines/'.basename($pdfRelativePath);

            return response('', 200, [
                'X-Accel-Redirect' => $internalUri,
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
            ]);
        }

        // Standard streamed download for testing/dev
        return Storage::disk('private')->download($pdfRelativePath, $filename, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
