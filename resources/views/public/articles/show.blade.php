<x-public-layout 
    :title="$article->title" 
    :description="$article->excerpt"
    :og-image="$article->featured_image ? asset('storage/' . $article->featured_image) : asset('storage/brand/logo-chitravidya.png')"
    og-type="article">

    @push('structured_data')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $article->title,
        'image' => [
            $article->featured_image ? asset('storage/' . $article->featured_image) : asset('storage/brand/logo-chitravidya.png'),
        ],
        'datePublished' => $article->published_at?->toISOString() ?: $article->created_at->toISOString(),
        'dateModified' => $article->updated_at?->toISOString(),
        'author' => [[
            '@type' => 'Person',
            'name' => $article->user->name,
        ]],
        'publisher' => [
            '@type' => 'Organization',
            'name' => \App\Models\SiteSetting::get('site_name', 'Chitra Vidya'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('storage/brand/logo-chitravidya.png'),
            ],
        ],
        'description' => $article->excerpt,
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @endpush
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <!-- Breadcrumbs & Category Badge -->
        <nav class="flex items-center gap-2 text-xs text-slate-500 flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-purple-700">Beranda</a>
            <span>&rsaquo;</span>
            <a href="{{ route('articles.index') }}" class="hover:text-purple-700">Berita</a>
            <span>&rsaquo;</span>
            <span class="text-slate-800 font-semibold">{{ $article->category->name ?? 'Umum' }}</span>
        </nav>

        <!-- Article Header -->
        <header class="space-y-4">
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ $article->publisher ? route('publishers.show', $article->publisher->slug) : '#' }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-bold uppercase tracking-wider {{ $article->publisher?->isOsis() ? 'bg-sky-100 text-sky-800 hover:bg-sky-200' : ($article->publisher?->isChitraVidya() ? 'bg-purple-100 text-purple-900 hover:bg-purple-200' : 'bg-slate-100 text-slate-800 hover:bg-slate-200') }}">
                    @if($article->publisher?->logo)
                        <img src="{{ asset($article->publisher->logo) }}" alt="{{ $article->publisher->name }}" class="w-4 h-4 object-contain inline-block">
                    @endif
                    <span>{{ $article->publisher?->name ?? 'Umum' }}</span>
                </a>
                <span class="text-xs text-slate-500">&bull;</span>
                <span class="text-xs text-slate-700 font-semibold">{{ $article->category->name ?? 'Berita' }}</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight" style="font-family: 'Merriweather', serif;">
                {{ $article->title }}
            </h1>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-xs text-slate-500 pt-3 border-t border-slate-200">
                <div class="flex items-center gap-6 flex-wrap">
                    <!-- Ditulis oleh -->
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-full bg-purple-700 text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr($article->user->name, 0, 2)) }}
                        </span>
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold block">Ditulis oleh:</span>
                            <span class="font-bold text-slate-900 block">{{ $article->user->name }}</span>
                            <span class="text-[10px] text-slate-500">{{ $article->user->kelas_atau_mapel ?: $article->user->tipe_akun->label() }}</span>
                        </div>
                    </div>

                    <!-- Diterbitkan oleh -->
                    <div class="flex items-center gap-2 pl-4 border-l border-slate-200">
                        @if($article->publisher?->logo)
                            <img src="{{ asset($article->publisher->logo) }}" alt="{{ $article->publisher->name }}" class="w-7 h-7 object-contain rounded">
                        @endif
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold block">Diterbitkan oleh:</span>
                            <a href="{{ $article->publisher ? route('publishers.show', $article->publisher->slug) : '#' }}" class="font-bold text-purple-700 hover:underline">
                                {{ $article->publisher?->name ?? 'Umum' }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="text-left sm:text-right">
                    <time datetime="{{ $article->published_at?->toISOString() ?: $article->created_at->toISOString() }}" class="block font-medium">
                        {{ $article->published_at?->translatedFormat('d F Y, H:i') ?: $article->created_at->translatedFormat('d F Y') }} WITA
                    </time>
                    <span class="text-[11px] text-slate-400">{{ number_format($article->view_count) }} kali dibaca</span>
                </div>
            </div>
        </header>

        <!-- Correction Note If Exists -->
        @if($article->correction_note)
            <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-md text-xs text-amber-900">
                <span class="font-bold block mb-0.5">Catatan Koreksi Redaksi:</span>
                {{ $article->correction_note }}
            </div>
        @endif

        <!-- Featured Image -->
        @if($article->featured_image)
            <figure class="space-y-2">
                <div class="rounded-2xl overflow-hidden bg-slate-100 shadow-sm border border-slate-200 max-h-[500px]">
                    <img src="{{ asset('storage/' . $article->featured_image) }}" 
                         alt="{{ $article->featured_alt }}" 
                         class="w-full h-full object-cover">
                </div>
                <figcaption class="flex items-center justify-between text-xs text-slate-500 px-1">
                    <span>{{ $article->featured_alt }}</span>
                    @if($article->featured_credit)
                        <span class="italic text-[11px] text-slate-400">{{ $article->featured_credit }}</span>
                    @endif
                </figcaption>
            </figure>
        @endif

        <!-- Excerpt Highlight -->
        @if($article->excerpt)
            <div class="text-base sm:text-lg font-medium text-slate-700 leading-relaxed border-l-4 border-purple-700 pl-4 py-1 italic bg-purple-50/40 rounded-r">
                {{ $article->excerpt }}
            </div>
        @endif

        <!-- Body Content (HTML Purifier Cleaned) -->
        <div class="prose prose-purple max-w-none text-slate-800 leading-relaxed text-base space-y-4" style="font-family: 'Merriweather', serif; font-size: 1.05rem; line-height: 1.8;">
            {!! $article->body !!}
        </div>

        <!-- Sources / Referensi -->
        @if($article->sources)
            <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-600 space-y-1">
                <span class="font-bold text-slate-800 block">Sumber Informasi & Referensi:</span>
                <p class="leading-relaxed">{{ $article->sources }}</p>
            </div>
        @endif

        <!-- Share / Back Links -->
        <div class="pt-8 border-t border-slate-200 flex items-center justify-between">
            <a href="{{ route('articles.index') }}" class="text-xs font-bold text-purple-700 hover:text-purple-900 underline flex items-center gap-1">
                &larr; Kembali ke Indeks Berita
            </a>
            <span class="text-xs text-slate-400">Chitra Vidya &bull; SMK Pariwisata Triatma Jaya Badung</span>
        </div>

        <!-- Related Articles -->
        @if($relatedArticles->isNotEmpty())
            <section class="pt-10 border-t border-slate-200">
                <h3 class="text-xl font-extrabold text-slate-900 tracking-tight mb-6">Berita Terkait Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($relatedArticles as $rel)
                        <article class="bg-white rounded-lg border border-slate-200 p-4 space-y-2 hover:border-purple-300 transition">
                            <span class="text-[10px] font-bold text-purple-700">{{ $rel->category->name ?? 'Berita' }}</span>
                            <h4 class="font-bold text-sm text-slate-900 line-clamp-2 hover:text-purple-700">
                                <a href="{{ route('articles.show', $rel->slug) }}">{{ $rel->title }}</a>
                            </h4>
                            <p class="text-[11px] text-slate-500 line-clamp-2">{{ $rel->excerpt }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
</x-public-layout>

