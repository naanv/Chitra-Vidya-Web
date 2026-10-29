<x-dashboard-layout>
    <x-slot name="header">
        {{ __('dashboard.menu.overview') }}
    </x-slot>

    <!-- Welcome Greeting & Identity -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">
                    {{ __('dashboard.welcome', ['name' => $user->name]) }}
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    {{ \App\Models\SiteSetting::get('publisher_name') }} · {{ \App\Models\SiteSetting::get('school_name') }}
                </p>
                @if($user->kelas_atau_mapel)
                    <p class="text-xs text-purple-700 font-semibold mt-1">
                        {{ $user->tipe_akun->label() }}: {{ $user->kelas_atau_mapel }}
                    </p>
                @endif
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('dashboard.articles.create') }}" 
                   class="inline-flex items-center gap-2 px-3.5 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tulis Berita Baru
                </a>
                <a href="{{ route('dashboard.magazines.create') }}" 
                   class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Unggah Majalah PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Highlight: Publikasi Portal Sekolah (Website Live & Public) - Khusus Editor & Admin -->
    @if(! $user->isKontributor())
    <div class="mb-8">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Publikasi Portal Sekolah (Live & Publik)
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Konten yang telah resmi terbit dan aktif dibaca oleh publik di portal Chitra Vidya.</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="text-xs font-semibold text-purple-700 hover:text-purple-900 flex items-center gap-1 transition">
                <span>Lihat Web Publik</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Kartu Total Berita Publik -->
            <div class="bg-gradient-to-br from-white to-purple-50/50 p-5 rounded-xl border border-purple-200 shadow-sm relative overflow-hidden group hover:border-purple-300 transition">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 mb-2">
                            ● Tayang di Publik
                        </span>
                        <div class="text-xs font-bold text-slate-600 uppercase tracking-wider">
                            Total Berita Terbit
                        </div>
                        <div class="mt-1 text-3xl font-extrabold text-purple-950">
                            {{ $stats['published_articles'] }}
                            <span class="text-xs font-semibold text-slate-500 font-normal">berita terbit</span>
                        </div>
                    </div>
                    <div class="p-3 bg-purple-100/70 text-purple-700 rounded-xl group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-purple-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 text-[11px]">Total naskah berita sistem: <strong class="text-slate-700">{{ $stats['total_articles'] }}</strong></span>
                    <a href="{{ route('dashboard.articles.index') }}" class="font-bold text-purple-700 hover:text-purple-900 transition flex items-center gap-1">
                        Kelola Berita &rarr;
                    </a>
                </div>
            </div>

            <!-- Kartu Total Majalah Publik -->
            <div class="bg-gradient-to-br from-white to-indigo-50/50 p-5 rounded-xl border border-indigo-200 shadow-sm relative overflow-hidden group hover:border-indigo-300 transition">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-100 text-indigo-800 mb-2">
                            ● 3D Flipbook Aktif
                        </span>
                        <div class="text-xs font-bold text-slate-600 uppercase tracking-wider">
                            Total Majalah Terbit
                        </div>
                        <div class="mt-1 text-3xl font-extrabold text-indigo-950">
                            {{ $stats['published_magazines'] }}
                            <span class="text-xs font-semibold text-slate-500 font-normal">edisi majalah</span>
                        </div>
                    </div>
                    <div class="p-3 bg-indigo-100/70 text-indigo-700 rounded-xl group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-indigo-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 text-[11px]">Total majalah terunggah: <strong class="text-slate-700">{{ $stats['total_magazines'] }}</strong></span>
                    <a href="{{ route('dashboard.magazines.index') }}" class="font-bold text-indigo-700 hover:text-indigo-900 transition flex items-center gap-1">
                        Kelola Majalah &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Quota Alert for Kontributor -->
    @if($user->isKontributor())
        <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mb-8">
            <h3 class="text-xs font-bold uppercase tracking-wider text-purple-900 mb-2">Status Kuota Antrean Kontributor</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white p-3 rounded-lg border border-purple-100 flex items-center justify-between">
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

                <div class="bg-white p-3 rounded-lg border border-purple-100 flex items-center justify-between">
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

    <!-- Statistics: Karya Pribadi yang Ditulis Sendiri -->
    <div class="mb-8">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">
            Karya & Draf Pribadi (Akun: {{ $user->name }})
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                    {{ __('dashboard.stats.my_drafts') }}
                </div>
                <div class="mt-2 text-3xl font-extrabold text-slate-900">
                    {{ $stats['my_drafts'] }}
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Draf karya pribadi yang belum diajukan</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                    {{ __('dashboard.stats.my_pending') }}
                </div>
                <div class="mt-2 text-3xl font-extrabold text-amber-600">
                    {{ $stats['my_pending'] }}
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Karya pribadi sedang ditinjau redaktur</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                    Karya Pribadi Terbit
                </div>
                <div class="mt-2 text-3xl font-extrabold text-purple-700">
                    {{ $stats['my_published'] }}
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Karya yang Anda tulis/unggah sendiri dan telah terbit</p>
            </div>
        </div>
    </div>

    <!-- Editorial Overview for Editor & Admin -->
    @if($user->role->canPublishDirectly())
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                        Status Ruang Redaksi & Manajemen Portal
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pemantauan antrean review karya dan keseluruhan data sistem.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-purple-100 text-purple-800">
                    Mode Redaksi & Admin
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                <div class="p-3 bg-amber-50/80 rounded-lg border border-amber-200">
                    <span class="text-xs text-amber-800 font-medium block">Antrean Berita:</span>
                    <span class="text-2xl font-bold text-amber-900">{{ $stats['pending_review_articles'] ?? 0 }}</span>
                    <a href="{{ route('dashboard.review.index', ['type' => 'berita']) }}" class="text-[11px] text-amber-700 hover:underline block mt-1 font-semibold">Tinjau antrean &rarr;</a>
                </div>
                <div class="p-3 bg-amber-50/80 rounded-lg border border-amber-200">
                    <span class="text-xs text-amber-800 font-medium block">Antrean Majalah:</span>
                    <span class="text-2xl font-bold text-amber-900">{{ $stats['pending_review_magazines'] ?? 0 }}</span>
                    <a href="{{ route('dashboard.review.index', ['type' => 'majalah']) }}" class="text-[11px] text-amber-700 hover:underline block mt-1 font-semibold">Tinjau antrean &rarr;</a>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200">
                    <span class="text-xs text-slate-600 font-medium block">Total Berita Sistem:</span>
                    <span class="text-2xl font-bold text-slate-900">{{ $stats['total_articles'] ?? 0 }}</span>
                    <span class="text-[11px] text-slate-400 block mt-1">Draf, pending & terbit</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200">
                    <span class="text-xs text-slate-600 font-medium block">Total Majalah Sistem:</span>
                    <span class="text-2xl font-bold text-slate-900">{{ $stats['total_magazines'] ?? 0 }}</span>
                    <span class="text-[11px] text-slate-400 block mt-1">Naskah terunggah</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 col-span-2 sm:col-span-1">
                    <span class="text-xs text-slate-600 font-medium block">Total Pengguna:</span>
                    <span class="text-2xl font-bold text-slate-900">{{ $stats['total_users'] ?? 0 }}</span>
                    <a href="{{ route('dashboard.users.index') }}" class="text-[11px] text-purple-700 hover:underline block mt-1 font-semibold">Kelola akun &rarr;</a>
                </div>
            </div>
        </div>
    @endif
</x-dashboard-layout>
