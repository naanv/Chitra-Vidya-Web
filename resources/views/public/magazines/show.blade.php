<x-public-layout 
    :title="$magazine->title" 
    :description="$magazine->description"
    :og-image="$magazine->cover_image ? asset('storage/' . $magazine->cover_image) : asset('storage/brand/logo-chitravidya.png')"
    og-type="book">
    <div class="py-8 bg-slate-900 text-slate-100 min-h-screen" 
         x-data="{
             pageFlip: null,
             currentPage: 1,
             totalPages: {{ count($pages) }},
             pages: {{ json_encode($pages) }},
             isFullscreen: false,
             zoomLevel: 1,
             showThumbnails: false,
             initFlipbook() {
                 if (this.totalPages === 0) return;
                 this.$nextTick(() => {
                     const container = this.$refs.flipbookContainer;
                     if (!container || !window.PageFlip) return;

                     container.innerHTML = '';

                     const containerWidth = this.$refs.readerWrapper ? this.$refs.readerWrapper.clientWidth : window.innerWidth;
                     const isPortrait = window.innerWidth < 800 || containerWidth < 850;
                     const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                     let pageWidth = 500;
                     let pageHeight = 707;

                     if (isPortrait) {
                         pageWidth = Math.min(containerWidth - 48, 450);
                         pageHeight = Math.round(pageWidth * 1.414);
                     } else {
                         const maxHalf = Math.floor((containerWidth - 64) / 2);
                         pageWidth = Math.min(520, maxHalf);
                         pageHeight = Math.round(pageWidth * 1.414);
                     }

                     this.pageFlip = new window.PageFlip(container, {
                         width: pageWidth,
                         height: pageHeight,
                         size: 'fixed',
                         minWidth: 260,
                         maxWidth: 800,
                         minHeight: 360,
                         maxHeight: 1200,
                         maxShadowOpacity: prefersReducedMotion ? 0 : 0.5,
                         showCover: true,
                         mobileScrollSupport: true,
                         usePortrait: isPortrait,
                         flippingTime: prefersReducedMotion ? 0 : 650,
                         useMouseEvents: true,
                         swipeDistance: 30,
                         showPageCorners: true,
                     });

                     this.pageFlip.loadFromImages(this.pages);

                     this.pageFlip.on('flip', (e) => {
                         const pageIndex = typeof e.data === 'number' ? e.data : this.pageFlip.getCurrentPageIndex();
                         this.currentPage = pageIndex + 1;
                     });

                     this.pageFlip.on('init', () => {
                         this.currentPage = this.pageFlip.getCurrentPageIndex() + 1;
                     });
                 });
             },
             nextPage() {
                 if (this.pageFlip) this.pageFlip.flipNext();
             },
             prevPage() {
                 if (this.pageFlip) this.pageFlip.flipPrev();
             },
             goToPage(num) {
                 if (this.pageFlip) {
                     this.pageFlip.turnToPage(num - 1);
                     this.currentPage = num;
                     this.showThumbnails = false;
                 }
             },
             toggleFullscreen() {
                 const elem = this.$refs.readerWrapper;
                 if (!document.fullscreenElement) {
                     elem.requestFullscreen().then(() => {
                         this.isFullscreen = true;
                     }).catch(err => console.error(err));
                 } else {
                     document.exitFullscreen().then(() => {
                         this.isFullscreen = false;
                     });
                 }
             },
             zoomIn() {
                 if (this.zoomLevel < 1.75) this.zoomLevel += 0.25;
             },
             zoomOut() {
                 if (this.zoomLevel > 0.75) this.zoomLevel -= 0.25;
             },
             resetZoom() {
                 this.zoomLevel = 1;
             }
         }"
         x-init="initFlipbook()"
         @keydown.window.arrow-right.prevent="nextPage()"
         @keydown.window.arrow-left.prevent="prevPage()">

        <!-- Screen reader announcement for page turns -->
        <div class="sr-only" aria-live="polite" aria-atomic="true"
             x-text="'Menampilkan halaman ' + currentPage + ' dari total ' + totalPages + ' halaman.'"></div>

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

            <!-- Flipbook Reader Container -->
            <div x-ref="readerWrapper" class="relative bg-slate-950 rounded-2xl border border-slate-800 shadow-2xl p-4 sm:p-6 overflow-hidden flex flex-col items-center">
                @if($magazine->conversion_status?->value === 'failed' || count($pages) === 0 || (count($pages) === 1 && ($magazine->page_count ?? 1) > 1))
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
                <!-- Toolbar Controls -->
                <div class="w-full flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-800 text-xs">
                    <!-- Page Nav Buttons -->
                    <div class="flex items-center gap-2">
                        <button @click="prevPage()" :disabled="currentPage <= 1"
                                class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 disabled:opacity-30 disabled:cursor-not-allowed text-white transition"
                                title="Halaman Sebelumnya (Panah Kiri)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        
                        <div class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 font-mono font-medium">
                            Hal. <span x-text="currentPage" class="font-bold text-white"></span> / <span x-text="totalPages"></span>
                        </div>

                        <button @click="nextPage()" :disabled="currentPage >= totalPages"
                                class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 disabled:opacity-30 disabled:cursor-not-allowed text-white transition"
                                title="Halaman Selanjutnya (Panah Kanan)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    <!-- Reader Features (Zoom, Thumbnails, Fullscreen) -->
                    <div class="flex items-center gap-2">
                        <!-- Thumbnails Toggle -->
                        <button @click="showThumbnails = !showThumbnails"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 font-medium flex items-center gap-1.5 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            <span>Daftar Halaman</span>
                        </button>

                        <!-- Zoom Controls -->
                        <div class="hidden sm:flex items-center bg-slate-900 border border-slate-800 rounded-lg overflow-hidden">
                            <button @click="zoomOut()" class="p-1.5 hover:bg-slate-800 text-slate-300" title="Perkecil">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                            </button>
                            <button @click="resetZoom()" class="px-2 py-1 text-[11px] font-mono text-slate-400 hover:text-white" x-text="Math.round(zoomLevel * 100) + '%'"></button>
                            <button @click="zoomIn()" class="p-1.5 hover:bg-slate-800 text-slate-300" title="Perbesar">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </div>

                        <!-- Fullscreen Button -->
                        <button @click="toggleFullscreen()"
                                class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition"
                                title="Mode Layar Penuh">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Thumbnails Drawer / Overlay -->
                <div x-show="showThumbnails" x-transition 
                     class="w-full mb-4 p-3 bg-slate-900 rounded-xl border border-slate-800 max-h-48 overflow-x-auto overflow-y-hidden flex items-center gap-3 scrollbar-thin">
                    <template x-for="(pageUrl, idx) in pages" :key="idx">
                        <button @click="goToPage(idx + 1)"
                                :class="currentPage === (idx + 1) ? 'ring-2 ring-purple-500 scale-105' : 'opacity-60 hover:opacity-100'"
                                class="shrink-0 aspect-3/4 h-36 bg-slate-800 rounded-lg overflow-hidden border border-slate-700 transition flex flex-col items-center">
                            <img :src="pageUrl" :alt="'Lembar ' + (idx + 1)" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>

                <!-- Flipbook Surface -->
                <div class="w-full flex justify-center items-center py-4 min-h-[460px] sm:min-h-[660px] select-none transition-all duration-200"
                     :class="zoomLevel > 1 ? 'overflow-auto cursor-grab' : 'overflow-hidden'">
                    <div :style="'transform: scale(' + zoomLevel + '); transform-origin: center center; transition: transform 0.2s ease;'"
                         class="flex items-center justify-center p-2">
                        <div x-ref="flipbookContainer" class="flipbook-wrapper shadow-2xl mx-auto rounded-lg overflow-hidden bg-slate-900">
                            <!-- Canvas interaktif di-render oleh PageFlip.loadFromImages -->
                        </div>
                    </div>
                </div>

                <!-- Flipbook Bottom Info Bar -->
                <div class="w-full pt-4 mt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                    <div class="flex items-center gap-2">
                        <kbd class="px-1.5 py-0.5 rounded bg-slate-800 border border-slate-700 text-slate-300 font-mono text-[10px]">&larr;</kbd>
                        <kbd class="px-1.5 py-0.5 rounded bg-slate-800 border border-slate-700 text-slate-300 font-mono text-[10px]">&rarr;</kbd>
                        <span>Gunakan panah keyboard untuk membalik halaman</span>
                    </div>
                    <span>Ditenagai oleh Pembaca Digital Chitra Vidya</span>
                </div>
                @endif
            </div>

            <!-- Magazine Info & Metadata Card -->
            <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider {{ $magazine->publisher->value === 'jurnalistik' ? 'bg-purple-900 text-purple-200' : 'bg-blue-900 text-blue-200' }}">
                        {{ $magazine->publisher->label() }}
                    </span>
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
</x-public-layout>

