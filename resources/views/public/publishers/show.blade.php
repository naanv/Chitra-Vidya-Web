<x-public-layout :title="$publisher->name . ' - Terbitan Resmi'">
    <div class="bg-slate-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            <!-- Header Penerbit -->
            <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm flex flex-col md:flex-row items-center gap-6">
                <div class="w-24 h-24 rounded-2xl flex items-center justify-center p-3 shadow-inner {{ $publisher->isOsis() ? 'bg-sky-50 border border-sky-200' : ($publisher->isChitraVidya() ? 'bg-purple-50 border border-purple-200' : 'bg-slate-100 border border-slate-200') }}">
                    @if($publisher->logo)
                        <img src="{{ asset($publisher->logo) }}" alt="{{ $publisher->name }}" class="max-h-full max-w-full object-contain">
                    @else
                        <span class="text-3xl font-extrabold text-slate-700">{{ substr($publisher->name, 0, 2) }}</span>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-2 {{ $publisher->isOsis() ? 'bg-sky-100 text-sky-800' : ($publisher->isChitraVidya() ? 'bg-purple-100 text-purple-900' : 'bg-slate-200 text-slate-700') }}">
                        Lembaga Penerbit Resmi
                    </div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $publisher->name }}</h1>
                    <p class="mt-2 text-slate-600 max-w-2xl text-sm leading-relaxed">
                        {{ $publisher->description ?? 'Media publikasi resmi SMK Pariwisata Triatma Jaya Badung.' }}
                    </p>

                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-4 mt-4 text-xs text-slate-500">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            <strong>{{ $articles->total() }}</strong> Berita Terbit
                        </span>
                        <span>•</span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <strong>{{ $magazines->total() }}</strong> Majalah Terbit
                        </span>
                    </div>
                </div>
            </div>

            <!-- Filter Kategori -->
            @if($categories->isNotEmpty())
                <div class="flex items-center gap-2 overflow-x-auto pb-2 text-xs">
                    <span class="font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">Filter Kategori:</span>
                    <a href="{{ route('publishers.show', $publisher->slug) }}" class="px-3 py-1.5 rounded-full font-bold transition {{ !request('category') ? 'bg-purple-700 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">Semua</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('publishers.show', [$publisher->slug, 'category' => $cat->slug]) }}" class="px-3 py-1.5 rounded-full font-bold transition {{ request('category') === $cat->slug ? 'bg-purple-700 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Daftar Berita -->
            <div class="space-y-6">
                <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        Berita Diterbitkan {{ $publisher->name }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @forelse($articles as $article)
                        <article class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                            <div>
                                <div class="relative h-44 bg-slate-100 overflow-hidden">
                                    @if($article->featured_image)
                                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->featured_alt }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400 font-bold">{{ $publisher->name }}</div>
                                    @endif
                                </div>
                                <div class="p-4 space-y-2">
                                    <div class="text-[11px] text-slate-400 font-medium flex items-center gap-2">
                                        <span>{{ $article->category->name ?? 'Berita' }}</span>
                                        <span>•</span>
                                        <span>{{ $article->published_at?->format('d M Y') }}</span>
                                    </div>
                                    <h3 class="font-bold text-sm text-slate-900 line-clamp-2 hover:text-purple-700">
                                        <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                                    </h3>
                                    <p class="text-xs text-slate-500 line-clamp-2">{{ $article->excerpt }}</p>
                                </div>
                            </div>
                            <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 text-xs flex items-center justify-between">
                                <span class="text-slate-500 font-medium">Oleh: {{ $article->user->name }}</span>
                                <a href="{{ route('articles.show', $article->slug) }}" class="text-purple-700 font-bold hover:underline">Baca &rarr;</a>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-3 py-10 text-center text-slate-400 bg-white rounded-xl border border-slate-200">
                            Belum ada berita terbit untuk penerbit ini.
                        </div>
                    @endforelse
                </div>

                <div>
                    {{ $articles->links() }}
                </div>
            </div>

            <!-- Daftar Majalah -->
            <div class="space-y-6 pt-6">
                <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Majalah Diterbitkan {{ $publisher->name }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($magazines as $mag)
                        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                            <div>
                                <div class="relative h-64 bg-slate-100 overflow-hidden flex items-center justify-center">
                                    @if($mag->cover_image)
                                        <img src="{{ asset('storage/' . $mag->cover_image) }}" alt="{{ $mag->title }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="text-slate-400 font-bold p-4 text-center">{{ $mag->title }}</div>
                                    @endif
                                    <span class="absolute top-2 right-2 px-2 py-0.5 rounded text-[10px] font-bold bg-slate-900/80 text-white">
                                        {{ $mag->page_count ?? '-' }} Hal
                                    </span>
                                </div>
                                <div class="p-4 space-y-1">
                                    <span class="text-xs font-bold text-purple-700">{{ $mag->edition }}</span>
                                    <h3 class="font-bold text-slate-900 text-sm line-clamp-1">{{ $mag->title }}</h3>
                                    <p class="text-xs text-slate-500 line-clamp-2">{{ $mag->description }}</p>
                                </div>
                            </div>
                            <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                                <a href="{{ route('magazines.show', $mag->slug) }}" class="w-full py-2 bg-purple-700 hover:bg-purple-800 text-white rounded-lg text-xs font-bold text-center transition">
                                    Buka Flipbook &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 py-10 text-center text-slate-400 bg-white rounded-xl border border-slate-200">
                            Belum ada majalah terbit untuk penerbit ini.
                        </div>
                    @endforelse
                </div>

                <div>
                    {{ $magazines->links() }}
                </div>
            </div>

        </div>
    </div>
</x-public-layout>
