<x-public-layout>
    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Header Section -->
            <div class="border-b border-slate-200 pb-8">
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-purple-700 mb-2">
                    <span>Majalah Digital Sekolah</span>
                    <span>•</span>
                    <span>SMK Pariwisata Triatma Jaya Badung</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Arsip Majalah & Buletin Digital
                </h1>
                <p class="mt-2 text-slate-600 max-w-2xl text-sm leading-relaxed">
                    Karya kreatif dan liputan mendalam dari Ekstrakurikuler Jurnalistik Chitra Vidya serta OSIS TJ STAR. Baca langsung lembar demi lembar melalui pembaca flipbook digital.
                </p>

                <!-- Filter & Search Toolbar -->
                <div class="mt-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <!-- Publisher Tabs -->
                    <div class="inline-flex rounded-lg bg-white p-1 border border-slate-200 shadow-2xs">
                        <a href="{{ route('magazines.index', array_merge(request()->except(['publisher', 'page']))) }}" 
                           class="px-4 py-2 rounded-md text-xs font-bold transition {{ !request('publisher') ? 'bg-purple-700 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            Semua Penerbit
                        </a>
                        <a href="{{ route('magazines.index', array_merge(request()->except(['publisher', 'page']), ['publisher' => 'jurnalistik'])) }}" 
                           class="px-4 py-2 rounded-md text-xs font-bold transition {{ request('publisher') === 'jurnalistik' ? 'bg-purple-700 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            Jurnalistik
                        </a>
                        <a href="{{ route('magazines.index', array_merge(request()->except(['publisher', 'page']), ['publisher' => 'osis'])) }}" 
                           class="px-4 py-2 rounded-md text-xs font-bold transition {{ request('publisher') === 'osis' ? 'bg-purple-700 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            OSIS TJ STAR
                        </a>
                    </div>

                    <!-- Category & Search Form -->
                    <form method="GET" action="{{ route('magazines.index') }}" class="flex flex-wrap items-center gap-2">
                        @if(request('publisher'))
                            <input type="hidden" name="publisher" value="{{ request('publisher') }}">
                        @endif

                        <select name="kategori" onchange="this.form.submit()"
                                class="text-xs rounded-lg border-slate-200 bg-white py-2 pl-3 pr-8 font-medium text-slate-700 focus:ring-purple-600 focus:border-purple-600 shadow-2xs">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" {{ request('kategori') === $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <div class="relative">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari edisi/judul..."
                                   class="text-xs rounded-lg border-slate-200 bg-white py-2 pl-3 pr-8 w-44 sm:w-56 text-slate-700 focus:ring-purple-600 focus:border-purple-600 shadow-2xs">
                            <button type="submit" class="absolute right-2 top-2.5 text-slate-400 hover:text-purple-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </button>
                        </div>

                        @if(request()->hasAny(['publisher', 'kategori', 'q']))
                            <a href="{{ route('magazines.index') }}" class="text-xs font-medium text-slate-500 hover:text-purple-700 py-2 px-1">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Magazines Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($magazines as $magazine)
                    <article class="bg-white rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition overflow-hidden flex flex-col group">
                        <!-- Cover Section -->
                        <div class="relative aspect-3/4 bg-slate-100 overflow-hidden">
                            @if($magazine->cover_image)
                                <img src="{{ asset('storage/' . $magazine->cover_image) }}" 
                                     alt="Sampul {{ $magazine->title }}" 
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-103 transition duration-300">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-purple-900 text-white p-6 text-center">
                                    <svg class="w-16 h-16 text-purple-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    <span class="text-lg font-bold">{{ $magazine->title }}</span>
                                    <span class="text-xs text-purple-200 mt-1">{{ $magazine->edition }}</span>
                                </div>
                            @endif

                            <!-- Publisher Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-extrabold uppercase tracking-wider shadow-sm {{ $magazine->publisher->value === 'jurnalistik' ? 'bg-purple-900/90 text-white' : 'bg-blue-900/90 text-white' }}">
                                    {{ $magazine->publisher->label() }}
                                </span>
                            </div>

                            <!-- Page Count Badge -->
                            @if($magazine->page_count)
                                <div class="absolute bottom-3 right-3 bg-slate-900/80 backdrop-blur-xs text-white text-[10px] font-bold px-2 py-0.5 rounded shadow-sm">
                                    {{ $magazine->page_count }} Halaman
                                </div>
                            @endif
                        </div>

                        <!-- Info Section -->
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center gap-2 text-xs font-semibold text-purple-700">
                                    <span>{{ $magazine->edition }}</span>
                                    @if($magazine->category)
                                        <span>•</span>
                                        <span class="text-slate-500 font-normal">{{ $magazine->category->name }}</span>
                                    @endif
                                </div>
                                <h2 class="mt-1.5 text-base font-bold text-slate-900 group-hover:text-purple-700 transition leading-snug">
                                    <a href="{{ route('magazines.show', $magazine->slug) }}">
                                        {{ $magazine->title }}
                                    </a>
                                </h2>
                                <p class="mt-2 text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                    {{ $magazine->description }}
                                </p>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[11px] text-slate-400">
                                    {{ $magazine->published_at ? $magazine->published_at->isoFormat('MMMM Y') : '' }}
                                </span>
                                <a href="{{ route('magazines.show', $magazine->slug) }}" 
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-50 group-hover:bg-purple-700 text-purple-700 group-hover:text-white font-bold text-xs rounded-lg transition">
                                    Buka Flipbook
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <div class="w-16 h-16 bg-purple-50 text-purple-400 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Tidak ada majalah ditemukan</h3>
                        <p class="text-xs text-slate-500 mt-1">Coba gunakan filter pencarian atau kategori lain.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($magazines->hasPages())
                <div class="pt-6">
                    {{ $magazines->links() }}
                </div>
            @endif
        </div>
    </div>
</x-public-layout>

