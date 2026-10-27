<x-dashboard-layout>
    <x-slot name="header">
        {{ __('dashboard.menu.overview') }}
    </x-slot>

    <!-- Welcome Greeting & Identity -->
    <div class="bg-white rounded-lg border border-slate-200 p-6 mb-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">
                    {{ __('dashboard.welcome', ['name' => $user->name]) }}
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    {{ \App\Models\SiteSetting::get('publisher_name') }} · {{ \App\Models\SiteSetting::get('school_name') }}
                </p>
                @if($user->kelas_atau_mapel)
                    <p class="text-xs text-purple-700 font-medium mt-1">
                        {{ $user->tipe_akun->label() }}: {{ $user->kelas_atau_mapel }}
                    </p>
                @endif
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('dashboard.articles.create') }}" 
                   class="inline-flex items-center gap-2 px-3.5 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold rounded-md shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tulis Berita Baru
                </a>
                <a href="{{ route('dashboard.magazines.create') }}" 
                   class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-md shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Unggah Majalah PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Quota Alert for Kontributor -->
    @if($user->isKontributor())
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mb-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-purple-900 mb-2">Status Kuota Antrean Kontributor</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white p-3 rounded border border-purple-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-600 block">Berita Pending (Maks. 3):</span>
                        <span class="text-sm font-bold {{ $quota['articles_pending'] >= 3 ? 'text-rose-600' : 'text-purple-900' }}">
                            {{ $quota['articles_pending'] }} / 3
                        </span>
                    </div>
                    @if($quota['can_submit_article'])
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Tersedia</span>
                    @else
                        <span class="text-[11px] font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">Penuh</span>
                    @endif
                </div>

                <div class="bg-white p-3 rounded border border-purple-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-600 block">Majalah Pending (Maks. 1):</span>
                        <span class="text-sm font-bold {{ $quota['magazines_pending'] >= 1 ? 'text-rose-600' : 'text-purple-900' }}">
                            {{ $quota['magazines_pending'] }} / 1
                        </span>
                    </div>
                    @if($quota['can_submit_magazine'])
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Tersedia</span>
                    @else
                        <span class="text-[11px] font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">Penuh</span>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                {{ __('dashboard.stats.my_drafts') }}
            </div>
            <div class="mt-2 text-3xl font-extrabold text-slate-900">
                {{ $stats['my_drafts'] }}
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Hanya dapat dilihat oleh Anda</p>
        </div>

        <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                {{ __('dashboard.stats.my_pending') }}
            </div>
            <div class="mt-2 text-3xl font-extrabold text-amber-600">
                {{ $stats['my_pending'] }}
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Sedang dalam antrean review editor</p>
        </div>

        <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                {{ __('dashboard.stats.my_published') }}
            </div>
            <div class="mt-2 text-3xl font-extrabold text-purple-700">
                {{ $stats['my_published'] }}
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Telah resmi terbit di portal publik</p>
        </div>
    </div>

    <!-- Editorial Overview for Editor & Admin -->
    @if($user->role->canPublishDirectly())
        <div class="bg-white rounded-lg border border-slate-200 p-6 shadow-sm mb-8">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                    Status Ruang Redaksi
                </h3>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-purple-100 text-purple-800">
                    Mode Redaktur
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="p-3 bg-amber-50 rounded border border-amber-200">
                    <span class="text-xs text-amber-800 font-medium block">Antrean Berita:</span>
                    <span class="text-2xl font-bold text-amber-900">{{ $stats['pending_review_articles'] ?? 0 }}</span>
                </div>
                <div class="p-3 bg-amber-50 rounded border border-amber-200">
                    <span class="text-xs text-amber-800 font-medium block">Antrean Majalah:</span>
                    <span class="text-2xl font-bold text-amber-900">{{ $stats['pending_review_magazines'] ?? 0 }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded border border-slate-200">
                    <span class="text-xs text-slate-600 font-medium block">Total Berita Sistem:</span>
                    <span class="text-2xl font-bold text-slate-900">{{ $stats['total_articles'] ?? 0 }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded border border-slate-200">
                    <span class="text-xs text-slate-600 font-medium block">Total Pengguna:</span>
                    <span class="text-2xl font-bold text-slate-900">{{ $stats['total_users'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    @endif
</x-dashboard-layout>

