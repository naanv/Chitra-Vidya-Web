<x-dashboard-layout>
    <x-slot name="header">
        Antrean Review Redaksi
    </x-slot>

    <div class="space-y-8">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Ruang Meja Redaksi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Tinjau kiriman naskah dari kontributor siswa dan guru sebelum diterbitkan ke publik.</p>
        </div>

        @if(session('status'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        <!-- Antrean Berita -->
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    Antrean Berita Menunggu Review ({{ $pendingArticles->total() }})
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/50 text-slate-600 uppercase font-bold tracking-wider border-b border-slate-200">
                            <th class="py-3 px-4">Judul Berita</th>
                            <th class="py-3 px-4">Kategori & Penerbit</th>
                            <th class="py-3 px-4">Penulis</th>
                            <th class="py-3 px-4">Waktu Masuk</th>
                            <th class="py-3 px-4 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($pendingArticles as $article)
                            <tr class="hover:bg-amber-50/40 transition">
                                <td class="py-3.5 px-4 max-w-sm">
                                    <div class="font-bold text-slate-900 text-sm line-clamp-1">{{ $article->title }}</div>
                                    <p class="text-slate-500 text-[11px] line-clamp-1 mt-0.5">{{ $article->excerpt }}</p>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold {{ $article->publisher === \App\Enums\Publisher::Osis ? 'bg-sky-100 text-sky-800' : 'bg-purple-100 text-purple-800' }}">
                                        {{ $article->publisher->shortLabel() }}
                                    </span>
                                    <span class="text-slate-600 text-xs ml-1">{{ $article->category->name ?? 'Tanpa Kategori' }}</span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="text-slate-900 font-medium">{{ $article->user->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $article->user->kelas_atau_mapel ?: $article->user->tipe_akun->label() }}</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-500">
                                    {{ $article->updated_at->diffForHumans() }}
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="{{ route('dashboard.review.article', $article) }}" 
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded shadow-sm text-xs transition">
                                        Periksa Naskah &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">
                                    Tidak ada antrean berita pending saat ini. Semua naskah telah ditinjau!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pendingArticles->hasPages())
                <div class="p-3 border-t">
                    {{ $pendingArticles->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
