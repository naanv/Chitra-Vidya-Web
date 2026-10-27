<x-public-layout title="Indeks Berita Sekolah">
    <div class="bg-slate-50 border-b border-slate-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Arsip Berita & Liputan</h1>
            <p class="text-sm text-slate-600 mt-1">Kumpulan berita, kegiatan, prestasi, dan opini siswa SMK Pariwisata Triatma Jaya Badung.</p>

            <!-- Filters & Search Form -->
            <form action="{{ route('articles.index') }}" method="GET" class="mt-6 space-y-4">
                <div class="flex flex-col sm:flex-row items-center gap-3">
                    <div class="relative w-full sm:max-w-md">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berita berdasarkan judul..." 
                               class="w-full pl-4 pr-10 py-2.5 bg-white border border-slate-300 rounded-lg text-xs focus:border-purple-600 focus:ring-purple-600">
                    </div>

                    <div class="w-full sm:w-auto">
                        <select name="category" onchange="this.form.submit()" class="w-full text-xs border-slate-300 rounded-lg focus:border-purple-600 focus:ring-purple-600">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-lg shadow-sm transition">
                        Cari
                    </button>

                    @if(request()->hasAny(['q', 'category', 'publisher']))
                        <a href="{{ route('articles.index') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">
                            Reset Filter
                        </a>
                    @endif
                </div>

                <!-- Publisher Filter Pills (Jurnalistik vs OSIS) -->
                <div class="flex items-center gap-2 pt-1 flex-wrap">
                    <span class="text-xs font-bold text-slate-500 mr-1">Penerbit:</span>
                    <a href="{{ route('articles.index', array_merge(request()->except('publisher', 'page'), [])) }}" 
                       class="px-3 py-1 rounded-full text-xs font-bold transition {{ !request('publisher') ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100' }}">
                        Semua
                    </a>
                    <a href="{{ route('articles.index', array_merge(request()->except('page'), ['publisher' => 'jurnalistik'])) }}" 
                       class="px-3 py-1 rounded-full text-xs font-bold transition {{ request('publisher') === 'jurnalistik' ? 'bg-purple-700 text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-purple-50' }}">
                        Jurnalistik (Chitra Vidya)
                    </a>
                    <a href="{{ route('articles.index', array_merge(request()->except('page'), ['publisher' => 'osis'])) }}" 
                       class="px-3 py-1 rounded-full text-xs font-bold transition {{ request('publisher') === 'osis' ? 'bg-sky-600 text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-sky-50' }}">
                        OSIS TJ STAR
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Articles Grid Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($articles as $article)
                <article class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between hover:border-purple-300 hover:shadow-md transition">
                    <div>
                        <div class="relative h-48 bg-slate-100 overflow-hidden">
                            @if($article->featured_image)
                                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->featured_alt }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400 font-bold">Chitra Vidya</div>
                            @endif
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $article->publisher === \App\Enums\Publisher::Osis ? 'bg-sky-600 text-white' : 'bg-purple-700 text-white' }}">
                                {{ $article->publisher->shortLabel() }}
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

                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                {{ $article->excerpt }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium">Oleh {{ $article->user->name }}</span>
                        <a href="{{ route('articles.show', $article->slug) }}" class="font-bold text-purple-700 hover:text-purple-900">
                            Baca Berita &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full py-16 text-center text-slate-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    <p class="text-base font-bold">Tidak ada berita ditemukan</p>
                    <p class="text-xs mt-1">Coba sesuaikan kata kunci pencarian atau ubah filter kategori/penerbit.</p>
                </div>
            @endforelse
        </div>

        @if($articles->hasPages())
            <div class="mt-12">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</x-public-layout>

