<x-dashboard-layout>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('dashboard.magazines.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-purple-700 hover:text-purple-900 mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Daftar Majalah
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Majalah: {{ $magazine->title }}</h1>
                <div class="flex items-center gap-3 text-xs text-slate-500 mt-1">
                    <span>Status: <strong class="text-slate-800 uppercase">{{ $magazine->status->label() }}</strong></span>
                    <span>•</span>
                    <span>Konversi: <strong class="text-slate-800 uppercase">{{ $magazine->conversion_status?->value ?? 'queued' }}</strong></span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if($magazine->pdf_path)
                    <form action="{{ route('dashboard.magazines.reprocess', $magazine) }}" method="POST">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('Apakah Anda yakin ingin memproses/mengonversi ulang naskah PDF ini ke lembar WebP flipbook?')"
                                class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-lg transition border border-slate-300">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Konversi Ulang Flipbook
                        </button>
                    </form>
                @endif

                @if($magazine->status->value === 'published')
                    <div>
                        <a href="{{ route('magazines.show', $magazine->slug) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-3.5 py-2 bg-purple-100 hover:bg-purple-200 text-purple-900 font-semibold text-xs rounded-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Lihat Halaman Publik
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @if(session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @php
            $latestRevision = $magazine->reviewLogs()->where('to_status', 'revision_requested')->latest('created_at')->first();
        @endphp

        @if($latestRevision && $magazine->status->value === 'revision_requested')
            <div class="p-4 bg-orange-50 border-l-4 border-orange-500 rounded-r-lg">
                <div class="flex items-center gap-2 text-orange-900 font-bold text-sm">
                    <svg class="w-5 h-5 text-orange-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                    Catatan Revisi dari Redaksi:
                </div>
                <p class="mt-2 text-sm text-orange-800 whitespace-pre-line leading-relaxed">
                    {{ $latestRevision->note }}
                </p>
                <div class="mt-2 text-xs text-orange-600 font-medium">
                    Ditulis oleh {{ $latestRevision->actor->name ?? 'Redaksi' }} • {{ $latestRevision->created_at->diffForHumans() }}
                </div>
            </div>
        @endif

        <form action="{{ route('dashboard.magazines.update', $magazine) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('dashboard.magazines._form', [
                'magazine' => $magazine,
                'categories' => $categories,
                'publishers' => $publishers,
            ])
        </form>
    </div>
</x-dashboard-layout>
