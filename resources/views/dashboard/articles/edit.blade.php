<x-dashboard-layout>
    <x-slot name="header">
        Edit Berita: {{ Str::limit($article->title, 40) }}
    </x-slot>

    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-bold text-slate-900">Sunting Berita</h2>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold {{ $article->status->badgeClasses() }}">
                        {{ $article->status->label() }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Penulis: {{ $article->user->name }} · Terakhir disimpan: {{ $article->updated_at->diffForHumans() }}</p>
            </div>
            <a href="{{ route('dashboard.articles.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 underline">
                &larr; Kembali ke Daftar Berita
            </a>
        </div>

        <form action="{{ route('dashboard.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('dashboard.articles._form')
        </form>

        <!-- Riwayat Review Log -->
        @if(isset($reviewLogs) && $reviewLogs->isNotEmpty())
            <div class="mt-10 bg-white p-6 rounded-lg border border-slate-200 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4 pb-2 border-b">
                    Riwayat Review & Transisi Status
                </h3>
                <div class="space-y-4">
                    @foreach($reviewLogs as $log)
                        <div class="flex items-start gap-3 text-xs border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                            <span class="w-6 h-6 rounded-full bg-purple-100 text-purple-800 font-bold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($log->actor->name ?? 'S', 0, 1)) }}
                            </span>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-slate-800">{{ $log->actor->name ?? 'Sistem' }}</span>
                                    <span class="text-slate-400">{{ $log->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="px-1.5 py-0.5 rounded text-[10px] bg-slate-100 text-slate-700">{{ $log->from_status->label() }}</span>
                                    <span>&rarr;</span>
                                    <span class="px-1.5 py-0.5 rounded text-[10px] {{ $log->to_status->badgeClasses() }} font-semibold">{{ $log->to_status->label() }}</span>
                                </div>
                                @if($log->note)
                                    <p class="mt-1.5 text-slate-600 bg-slate-50 p-2 rounded text-xs border border-slate-100">
                                        "{{ $log->note }}"
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-dashboard-layout>

