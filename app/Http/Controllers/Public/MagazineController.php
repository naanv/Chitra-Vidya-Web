<?php

namespace App\Http\Controllers\Public;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Magazine;
use App\Models\Publisher;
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
        $query = Magazine::published()->with(['category', 'user', 'publisher']);

        // Filter by publisher
        $selectedPublisher = null;
        if ($request->filled('publisher')) {
            $pub = Publisher::where('slug', $request->publisher)->first();
            if ($pub) {
                $selectedPublisher = $pub->slug;
                $query->where('publisher_id', $pub->id);
            }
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
        $publishers = Publisher::active()->orderBy('sort_order')->get();

        return view('public.magazines.index', compact('magazines', 'categories', 'publishers', 'selectedPublisher'));
    }

    public function show(string $slug, PdfProcessor $pdfProcessor): View
    {
        $magazine = Magazine::where('slug', $slug)
            ->with(['category', 'user', 'publisher', 'reviewLogs.actor'])
            ->firstOrFail();

        $this->authorize('view', $magazine);

        $pages = $pdfProcessor->getPageUrls($magazine);

        $relatedMagazines = Magazine::published()
            ->where('id', '!=', $magazine->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('public.magazines.show', compact('magazine', 'pages', 'relatedMagazines'));
    }

    public function download(string $slug): StreamedResponse|Response
    {
        $magazine = Magazine::where('slug', $slug)->firstOrFail();

        $this->authorize('download', $magazine);

        if (! $magazine->pdf_path || ! Storage::disk('private')->exists($magazine->pdf_path)) {
            abort(404, 'Berkas PDF majalah tidak ditemukan.');
        }

        $downloadFilename = Str::slug($magazine->title).'-'.Str::slug($magazine->edition ?? 'edisi').'.pdf';

        return Storage::disk('private')->download($magazine->pdf_path, $downloadFilename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
