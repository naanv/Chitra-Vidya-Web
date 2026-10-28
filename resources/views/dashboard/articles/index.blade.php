<x-dashboard-layout>
    <x-slot name="header">
        Kelola Berita Sekolah
    </x-slot>

    <div class="space-y-6">
        <!-- Top Toolbar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Daftar Berita</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ auth()->user()->isKontributor() ? 'Karya liputan dan artikel yang Anda tulis.' : 'Semua berita dari kontributor dan redaksi.' }}
                </p>
            </div>

            <a href="{{ route('dashboard.articles.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded-md shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tulis Berita Baru
            </a>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-sm">
            <form method="GET" action="{{ route('dashboard.articles.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita..." 
                           class="w-full text-xs border-gray-300 rounded-md focus:border-purple-600 focus:ring-purple-600">
                </div>

                <div>
                    <select name="status" class="w-full text-xs border-gray-300 rounded-md focus:border-purple-600 focus:ring-purple-600">
                        <option value="">Semua Status</option>
                        @foreach(\App\Enums\ContentStatus::cases() as $st)
                            <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="publisher" class="w-full text-xs border-gray-300 rounded-md focus:border-purple-600 focus:ring-purple-600">
                        <option value="">Semua Penerbit</option>
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->slug }}" {{ request('publisher') === $pub->slug ? 'selected' : '' }}>{{ $pub->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="w-full py-2 bg-slate-900 text-white text-xs font-semibold rounded-md hover:bg-slate-800 transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'status', 'publisher', 'category_id']))
                        <a href="{{ route('dashboard.articles.index') }}" class="px-3 py-2 bg-slate-100 text-slate-600 text-xs rounded-md hover:bg-slate-200">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Session Message -->
        @if(session('status'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        <!-- Articles Table -->
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                            <th class="py-3 px-4">Judul & Cuplikan</th>
                            <th class="py-3 px-4">Penerbit & Kategori</th>
                            <th class="py-3 px-4">Penulis</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($articles as $article)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-4 max-w-sm">
                                    <div class="font-bold text-slate-900 text-sm line-clamp-1">
                                        @if($article->is_pinned)
                                            <span class="text-amber-500 font-bold" title="Berita Utama Disematkan">&#9733;</span>
                                        @endif
                                        {{ $article->title }}
                                    </div>
                                    <p class="text-slate-500 text-[11px] line-clamp-1 mt-0.5">
                                        {{ $article->excerpt ?: 'Belum ada cuplikan...' }}
                                    </p>
                                    <span class="text-[10px] text-slate-400 block mt-1">
                                        Slug: <code class="bg-slate-100 px-1 py-0.5 rounded">{{ $article->slug }}</code>
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold w-fit {{ $article->publisher?->isOsis() ? 'bg-sky-100 text-sky-800' : ($article->publisher?->isChitraVidya() ? 'bg-purple-100 text-purple-800' : 'bg-slate-100 text-slate-800') }}">
                                            {{ $article->publisher?->name ?? 'Umum' }}
                                        </span>
                                        <span class="text-slate-600 text-[11px]">
                                            {{ $article->category->name ?? 'Tanpa Kategori' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="text-slate-900 font-medium">{{ $article->user->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $article->user->tipe_akun->label() }}</div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold border {{ $article->status->badgeClasses() }}">
                                        {{ $article->status->label() }}
                                    </span>
                                    @if($article->published_at && $article->status === \App\Enums\ContentStatus::Published)
                                        <span class="text-[10px] text-slate-400 block mt-0.5">
                                            {{ $article->published_at->format('d M Y') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-2">
                                    @if($article->status === \App\Enums\ContentStatus::Published)
                                        <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="text-purple-700 hover:text-purple-900 font-medium">
                                            Lihat Publik &rarr;
                                        </a>
                                    @endif

                                    <!-- Author can retract pending -->
                                    @can('retract', $article)
                                        <form action="{{ route('dashboard.articles.retract', $article) }}" method="POST" class="inline" onsubmit="return confirm('Tarik kembali berita ini ke status draft?')">
                                            @csrf
                                            <button type="submit" class="text-amber-700 hover:text-amber-900 font-medium underline">
                                                Tarik ke Draft
                                            </button>
                                        </form>
                                    @endcan

                                    <!-- Author or Editor edit -->
                                    @can('update', $article)
                                        <a href="{{ route('dashboard.articles.edit', $article) }}" class="text-slate-700 hover:text-slate-900 font-medium">
                                            Edit
                                        </a>
                                    @endcan

                                    <!-- Editor review button -->
                                    @if($article->status === \App\Enums\ContentStatus::Pending && auth()->user()->role->canPublishDirectly())
                                        <a href="{{ route('dashboard.review.article', $article) }}" class="text-emerald-700 hover:text-emerald-900 font-bold">
                                            Tinjau &rarr;
                                        </a>
                                    @endif

                                    <!-- Delete -->
                                    @can('delete', $article)
                                        <form action="{{ route('dashboard.articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-500">
                                    <p class="text-sm font-medium">Belum ada data berita yang sesuai filter.</p>
                                    <p class="text-xs mt-1">Mulai tulis liputan berita baru dengan mengeklik tombol di atas.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($articles->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>

