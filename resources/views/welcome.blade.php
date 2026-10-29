<x-public-layout title="Portal Berita & Majalah Digital">
    <!-- Top Brand Hero Header with 3 Logos (PRD Section 25) -->
    <section class="bg-gradient-to-b from-purple-50/60 to-white py-12 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-center text-center">
                <!-- Three Logos: Chitra Vidya (largest), OSIS & Sekolah equal side-by-side -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-6 sm:gap-10 mb-6">
                    <!-- Logo Sekolah -->
                    <div class="order-2 sm:order-1 flex flex-col items-center">
                        <img src="{{ asset('storage/brand/logo-sekolah.jpg') }}" 
                             alt="Logo SMK Pariwisata Triatma Jaya Badung" 
                             class="h-14 sm:h-16 w-auto object-contain rounded-full shadow-sm hover:scale-105 transition">
                        <span class="text-[10px] font-bold text-slate-600 mt-2 tracking-wide uppercase">SMK Pariwisata Triatma Jaya</span>
                    </div>

                    <!-- Logo Chitra Vidya (Terkemuka / Terbesar) -->
                    <div class="order-1 sm:order-2 flex flex-col items-center">
                        <img src="{{ asset('storage/brand/logo-chitravidya.png') }}" 
                             alt="Logo Chitra Vidya" 
                             class="h-24 sm:h-28 w-auto object-contain drop-shadow-sm hover:scale-105 transition">
                        <span class="text-xs font-black text-purple-900 mt-2 tracking-wider uppercase">Chitra Vidya</span>
                    </div>

                    <!-- Logo OSIS -->
                    <div class="order-3 flex flex-col items-center">
                        <img src="{{ asset('storage/brand/logo-osis.jpg') }}" 
                             alt="Logo OSIS TJ STAR" 
                             class="h-14 sm:h-16 w-auto object-contain rounded-full shadow-sm hover:scale-105 transition">
                        <span class="text-[10px] font-bold text-slate-600 mt-2 tracking-wide uppercase">OSIS TJ STAR</span>
                    </div>
                </div>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight max-w-2xl">
                    Portal Berita & Majalah Digital Sekolah
                </h1>
                <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-xl">
                    {{ $publisherName }}, {{ $schoolName }}.
                </p>

                <!-- Search Bar -->
                <form action="{{ route('articles.index') }}" method="GET" class="mt-8 w-full max-w-lg">
                    <div class="relative flex items-center">
                        <input type="text" name="q" placeholder="Cari berita, prestasi, liputan sekolah..." 
                               class="w-full pl-5 pr-28 py-3 bg-white border border-slate-300 rounded-full shadow-sm text-sm focus:border-purple-600 focus:ring-purple-600 placeholder-slate-400">
                        <button type="submit" 
                                class="absolute right-1.5 px-5 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-full shadow transition">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
        <!-- Section: Berita Utama / Pinned Article -->
        @if($pinnedArticle)
            <section>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                        <span class="w-3 h-3 bg-purple-700 rounded-full"></span>
                        Berita Utama
                    </h2>
                    @if($pinnedArticle->is_pinned)
                        <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-2.5 py-1 rounded-full border border-purple-200 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-purple-700" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            Disematkan Redaksi
                        </span>
                    @else
                        <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full border border-slate-200">
                            Berita Terkini
                        </span>
                    @endif
                </div>

                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-2 hover:shadow-md transition">
                    <div class="relative h-64 md:h-full bg-slate-100">
                        @if($pinnedArticle->featured_image)
                            <img src="{{ asset('storage/' . $pinnedArticle->featured_image) }}" alt="{{ $pinnedArticle->featured_alt }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 font-bold">Chitra Vidya</div>
                        @endif
                        <span class="absolute top-4 left-4 px-2.5 py-1 rounded-md text-xs font-extrabold uppercase tracking-wide {{ $pinnedArticle->publisher?->isOsis() ? 'bg-sky-600 text-white' : ($pinnedArticle->publisher?->isChitraVidya() ? 'bg-purple-700 text-white' : 'bg-slate-800 text-white') }}">
                            {{ $pinnedArticle->publisher?->name ?? 'Umum' }}
                        </span>
                    </div>

                    <div class="p-6 md:p-8 flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                                <span>{{ $pinnedArticle->category->name ?? 'Berita' }}</span>
                                <span>&bull;</span>
                                <span>{{ $pinnedArticle->published_at?->format('d M Y') ?: $pinnedArticle->created_at->format('d M Y') }}</span>
                            </div>

                            <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight hover:text-purple-700 transition">
                                <a href="{{ route('articles.show', $pinnedArticle->slug) }}">
                                    {{ $pinnedArticle->title }}
                                </a>
                            </h3>

                            <p class="text-slate-600 text-sm leading-relaxed line-clamp-3">
                                {{ $pinnedArticle->excerpt }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-slate-100 text-xs">
                            <span class="font-semibold text-slate-700">Oleh {{ $pinnedArticle->user->name }}</span>
                            <a href="{{ route('articles.show', $pinnedArticle->slug) }}" class="font-bold text-purple-700 hover:text-purple-900 inline-flex items-center gap-1">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            </section>
        @endif

        <!-- Section: Berita Terbaru Grid -->
        <section>
            <div class="flex items-center justify-between mb-8 pb-3 border-b border-slate-200">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Kabar Terkini Sekolah</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Liputan terbaru seputar kegiatan pariwisata, OSIS, dan civitas akademika</p>
                </div>
                <a href="{{ route('articles.index') }}" class="text-xs font-bold text-purple-700 hover:text-purple-900 underline">
                    Lihat Semua Berita &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($latestArticles as $article)
                    <article class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between hover:border-purple-300 hover:shadow-md transition">
                        <div>
                            <div class="relative h-48 bg-slate-100 overflow-hidden">
                                @if($article->featured_image)
                                    <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->featured_alt }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 font-bold">Chitra Vidya</div>
                                @endif
                                <span class="absolute top-3 left-3 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $article->publisher?->isOsis() ? 'bg-sky-600 text-white' : ($article->publisher?->isChitraVidya() ? 'bg-purple-700 text-white' : 'bg-slate-800 text-white') }}">
                                    {{ $article->publisher?->name ?? 'Umum' }}
                                </span>
                            </div>

                            <div class="p-5 space-y-2">
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 font-medium">
                                    <span>{{ $article->category->name ?? 'Berita' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $article->published_at?->format('d M Y') ?: $article->created_at->format('d M Y') }}</span>
                                </div>

                                <h3 class="font-bold text-base text-slate-900 leading-snug line-clamp-2 hover:text-purple-700 transition">
                                    <a href="{{ route('articles.show', $article->slug) }}">
                                        {{ $article->title }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $article->excerpt }}
                                </p>
                            </div>
                        </div>

                        <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-500">{{ $article->user->name }}</span>
                            <a href="{{ route('articles.show', $article->slug) }}" class="font-bold text-purple-700 hover:text-purple-900">
                                Baca &rarr;
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-400 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                        Belum ada berita yang diterbitkan.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Section: Kanal Kategori Cepat -->
        @if($categories->isNotEmpty())
            <section class="bg-slate-50 p-6 rounded-2xl border border-slate-200">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">Jelajahi Berdasarkan Kategori</h2>
                <div class="flex items-center gap-3 flex-wrap">
                    @foreach($categories as $cat)
                        <a href="{{ route('articles.index', ['category' => $cat->slug]) }}" 
                           class="inline-flex items-center gap-2 px-4 py-2 bg-white hover:bg-purple-700 hover:text-white rounded-full text-xs font-semibold text-slate-800 border border-slate-200 shadow-sm transition group">
                            <span>{{ $cat->name }}</span>
                            <span class="text-[10px] bg-slate-100 group-hover:bg-purple-800 text-slate-600 group-hover:text-purple-100 px-2 py-0.5 rounded-full font-bold">
                                {{ $cat->articles_count }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Section: Majalah Digital Terbaru -->
        <section id="majalah" class="pt-6">
            <div class="flex items-center justify-between mb-8 pb-3 border-b border-slate-200">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Majalah Digital Sekolah</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Edisi buletin dan majalah resmi sekolah dengan pengalaman flipbook interaktif</p>
                </div>
            </div>

            @if($latestMagazines->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($latestMagazines as $mag)
                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
                            <div class="h-64 bg-slate-100 rounded-lg overflow-hidden mb-3">
                                @if($mag->cover_image)
                                    <img src="{{ asset('storage/' . $mag->cover_image) }}" alt="{{ $mag->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 font-bold">Sampul Majalah</div>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-slate-900">{{ $mag->title }}</h3>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $mag->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center text-slate-400 bg-slate-50 rounded-xl border border-dashed border-slate-200 text-xs">
                    Edisi majalah digital pertama sedang dipersiapkan oleh tim redaksi.
                </div>
            @endif
        </section>
    </div>
</x-public-layout>
