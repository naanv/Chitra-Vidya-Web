<x-public-layout 
    :title="$magazine->title" 
    :description="$magazine->description"
    :og-image="$magazine->cover_image ? asset('storage/' . $magazine->cover_image) : asset('storage/brand/logo-chitravidya.png')"
    og-type="book">

    @push('styles')
        <link href="{{ asset('vendor/dflip/css/dflip.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('vendor/dflip/css/themify-icons.min.css') }}" rel="stylesheet" type="text/css">
        <style>
            .df-container {
                background: transparent !important;
            }
            .df-container.df-fullscreen {
                z-index: 999999 !important;
            }

            /* Floating Control Toolbar Bar (Bilah Navigasi Kontrol Bawah) */
            .df-floating .df-ui-controls {
                background-color: #0f172a !important; /* slate-900 */
                border: 1px solid #334155 !important; /* slate-700 */
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.6), 0 8px 10px -6px rgba(0, 0, 0, 0.5) !important;
                border-radius: 10px !important;
                overflow: hidden !important;
            }

            /* Tombol-tombol kontrol */
            .df-ui-controls .df-ui-btn {
                background-color: #0f172a !important;
                color: #ffffff !important;
                font-weight: 600 !important;
                transition: all 0.2s ease !important;
            }

            .df-ui-controls .df-ui-btn:hover {
                background-color: #7c1fa0 !important; /* Ungu Khas Chitra Vidya */
                color: #ffffff !important;
            }

            .df-ui-controls .df-ui-btn.df-active {
                background-color: #7c1fa0 !important;
                color: #ffffff !important;
            }

            .df-ui-controls .df-ui-btn.disabled,
            .df-ui-controls .df-ui-btn.disabled:hover {
                color: #475569 !important; /* slate-600 */
                background-color: #0f172a !important;
                cursor: not-allowed !important;
            }

            /* Indikator Nomor Halaman (Contoh: 9/32) */
            .df-ui-controls .df-ui-page {
                background-color: #1e293b !important; /* slate-800 */
                color: #ffffff !important;
                font-weight: 700 !important;
                border-left: 1px solid #334155 !important;
                border-right: 1px solid #334155 !important;
            }

            .df-ui-controls .df-ui-page label {
                color: #ffffff !important;
                font-weight: 700 !important;
                font-size: 13px !important;
                letter-spacing: 0.5px !important;
            }

            .df-ui-controls .df-ui-page input {
                color: #ffffff !important;
                background-color: #0f172a !important;
                border: 1px solid #a855f7 !important;
            }

            /* Tombol Panah Kiri-Kanan di Sisi Lembaran Flipbook */
            .df-container > .df-ui-btn.df-ui-prev,
            .df-container > .df-ui-btn.df-ui-next {
                background-color: rgba(15, 23, 42, 0.85) !important;
                color: #ffffff !important;
                border-radius: 8px !important;
                border: 1px solid rgba(255, 255, 255, 0.15) !important;
                backdrop-filter: blur(6px) !important;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
                transition: all 0.2s ease !important;
            }

            .df-container > .df-ui-btn.df-ui-prev:hover,
            .df-container > .df-ui-btn.df-ui-next:hover {
                background-color: #7c1fa0 !important;
                color: #ffffff !important;
                opacity: 1 !important;
                transform: scale(1.08) !important;
            }

            /* Laci Panel Thumbnail Halaman */
            .df-sidemenu {
                background-color: #0f172a !important;
                border-right: 1px solid #334155 !important;
                color: #ffffff !important;
            }

            .df-sidemenu .df-ui-sidemenu-close {
                background-color: #7c1fa0 !important;
                color: #ffffff !important;
            }

            .df-sidemenu .df-thumb-container {
                background-color: transparent !important;
            }

            .df-sidemenu .df-thumb-item {
                border-color: #334155 !important;
                color: #cbd5e1 !important;
            }

            .df-sidemenu .df-thumb-item:hover,
            .df-sidemenu .df-thumb-item.df-thumb-active {
                border-color: #c084fc !important;
                box-shadow: 0 0 10px rgba(192, 132, 252, 0.4) !important;
            }
        </style>
    @endpush

    <div class="py-8 bg-slate-900 text-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Breadcrumb & Top Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-xs">
                <nav class="flex items-center gap-2 text-slate-400">
                    <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                    <span>/</span>
                    <a href="{{ route('magazines.index') }}" class="hover:text-white transition">Majalah</a>
                    <span>/</span>
                    <span class="text-purple-400 font-semibold truncate max-w-xs">{{ $magazine->title }}</span>
                </nav>

                <div class="flex items-center gap-3">
                    @can('download', $magazine)
                        <a href="{{ route('magazines.download', $magazine->slug) }}" 
                           class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded-lg shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Unduh PDF ({{ $magazine->pdf_size ? number_format($magazine->pdf_size / 1048576, 1) . ' MB' : '' }})
                        </a>
                    @endcan

                    @can('update', $magazine)
                        <a href="{{ route('dashboard.magazines.edit', $magazine) }}" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 font-medium rounded-lg transition">
                            Edit Majalah
                        </a>
                    @endcan
                </div>
            </div>

            <!-- 3D Flipbook Reader Container -->
            <div class="relative bg-slate-950 rounded-2xl border border-slate-800 shadow-2xl p-2 sm:p-4 overflow-hidden">
                @if($magazine->conversion_status?->value === 'failed' || count($pages) === 0)
                    <div class="py-12 sm:py-16 px-4 text-center max-w-lg mx-auto flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl bg-purple-950/60 border border-purple-800/50 text-purple-400 flex items-center justify-center mb-4 shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Pratinjau Flipbook Sedang Disiapkan</h3>
                        <p class="text-sm text-slate-400 mb-6 leading-relaxed">
                            Lembar gambar interaktif untuk majalah ini belum selesai dikonversi. Anda dapat membaca naskah lengkap melalui tombol unduh PDF di atas.
                        </p>
                        @can('download', $magazine)
                            <a href="{{ route('magazines.download', $magazine->slug) }}" 
                               class="inline-flex items-center gap-2 px-5 py-2.5 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded-lg shadow-md transition text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Unduh Naskah PDF Majalah ({{ $magazine->pdf_size ? number_format($magazine->pdf_size / 1048576, 1) . ' MB' : '' }})
                            </a>
                        @endcan

                        @auth
                            @if(auth()->user()->isEditor() || auth()->user()->isAdmin())
                                <div class="mt-8 p-4 bg-slate-900 border border-amber-600/40 rounded-xl text-left text-xs text-amber-200/90 space-y-2.5 w-full">
                                    <div class="font-bold flex items-center gap-2 text-amber-400">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        Pemberitahuan Tim Redaksi & Admin
                                    </div>
                                    <p class="leading-relaxed">
                                        Server belum memiliki utilitas <code class="bg-slate-950 px-1.5 py-0.5 rounded text-amber-300 font-mono">poppler-utils</code> (<code class="text-amber-300 font-mono">pdftoppm</code>) untuk mengekstrak lembar PDF menjadi WebP. Pasang paket melalui terminal Linux Anda:
                                    </p>
                                    <div class="p-2.5 bg-slate-950 rounded-lg font-mono text-[11px] text-purple-300 select-all border border-slate-800">
                                        sudo apt update && sudo apt install -y poppler-utils
                                    </div>
                                    <div class="pt-2 flex items-center justify-between">
                                        <span class="text-slate-400">Setelah terpasang, klik tombol berikut:</span>
                                        <form action="{{ route('dashboard.magazines.reprocess', $magazine) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold rounded-lg text-xs transition shadow">
                                                Konversi Ulang Sekarang
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endauth
                    </div>
                @else
                    <!-- 3D WebGL Flipbook Reader -->
                    <div id="dflip_magazine" class="_df_book" style="height: 680px; width: 100%;"></div>
                @endif
            </div>

            <!-- Magazine Info & Metadata Card -->
            <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ $magazine->publisher ? route('publishers.show', $magazine->publisher->slug) : '#' }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider {{ $magazine->publisher?->isOsis() ? 'bg-sky-950 text-sky-300 border border-sky-800' : ($magazine->publisher?->isChitraVidya() ? 'bg-purple-950 text-purple-300 border border-purple-800' : 'bg-slate-800 text-slate-300 border border-slate-700') }}">
                        @if($magazine->publisher?->logo)
                            <img src="{{ asset($magazine->publisher->logo) }}" alt="{{ $magazine->publisher->name }}" class="w-4 h-4 object-contain">
                        @endif
                        <span>{{ $magazine->publisher?->name ?? 'Umum' }}</span>
                    </a>
                    <span class="px-3 py-1 rounded-md bg-slate-800 text-slate-300 text-xs font-semibold">
                        {{ $magazine->edition }}
                    </span>
                    @if($magazine->category)
                        <span class="px-3 py-1 rounded-md bg-slate-800 text-slate-400 text-xs font-medium">
                            {{ $magazine->category->name }}
                        </span>
                    @endif
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ $magazine->title }}</h1>
                    <div class="mt-2 flex flex-wrap items-center gap-4 text-xs text-slate-400">
                        @if($magazine->published_at)
                            <div>Terbit: {{ $magazine->published_at->isoFormat('D MMMM Y') }}</div>
                        @endif
                        @if($magazine->page_count)
                            <div>• {{ $magazine->page_count }} Halaman</div>
                        @endif
                        @if($magazine->credit)
                            <div>• Redaksi: <span class="text-slate-200">{{ $magazine->credit }}</span></div>
                        @endif
                    </div>
                </div>

                <div class="border-t border-slate-800 pt-4 text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                    {{ $magazine->description }}
                </div>
            </div>

            <!-- Related / Other Magazines -->
            @if($relatedMagazines->count() > 0)
                <div class="space-y-4 pt-4">
                    <h3 class="text-lg font-bold text-white">Edisi Majalah Lainnya</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        @foreach($relatedMagazines as $related)
                            <a href="{{ route('magazines.show', $related->slug) }}" 
                               class="bg-slate-950 p-4 rounded-xl border border-slate-800 hover:border-purple-600 transition flex items-center gap-4 group">
                                @if($related->cover_image)
                                    <img src="{{ asset('storage/' . $related->cover_image) }}" alt="" class="w-14 h-20 object-cover rounded bg-slate-800 shrink-0">
                                @else
                                    <div class="w-14 h-20 bg-purple-900/50 rounded flex items-center justify-center font-bold text-xs text-purple-300 shrink-0">
                                        PDF
                                    </div>
                                @endif
                                <div class="overflow-hidden">
                                    <div class="text-xs font-semibold text-purple-400">{{ $related->edition }}</div>
                                    <h4 class="font-bold text-sm text-white group-hover:text-purple-300 transition truncate mt-0.5">
                                        {{ $related->title }}
                                    </h4>
                                    <div class="text-[11px] text-slate-500 mt-1">{{ $related->page_count ?? '-' }} Halaman</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        @if($magazine->conversion_status?->value !== 'failed' && count($pages) > 0)
            <script src="{{ asset('vendor/dflip/js/libs/jquery.min.js') }}" type="text/javascript"></script>
            <script src="{{ asset('vendor/dflip/js/dflip.min.js') }}" type="text/javascript"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var pages = @json($pages);
                    if (!pages || pages.length === 0) return;

                    var options = {
                        source: pages,
                        height: 680,
                        webgl: true,
                        hard: "cover",
                        soundFile: "{{ asset('vendor/dflip/sound/turn2.mp3') }}",
                        imagesFolder: "{{ asset('vendor/dflip/images') }}/",
                        backgroundColor: "transparent",
                        scrollWheel: false,
                        allControls: "thumbnail,altPrev,pageNumber,altNext,play,zoomIn,zoomOut,fullScreen",
                        hideControls: "share,download",
                    };

                    if (window.jQuery && window.jQuery.fn.flipBook) {
                        window.jQuery("#dflip_magazine").flipBook(pages, options);
                    }
                });
            </script>
        @endif
    @endpush
</x-public-layout>
