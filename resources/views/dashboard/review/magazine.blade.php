<x-dashboard-layout>
    <div class="space-y-6" x-data="{
        action: 'approve',
        checkOriginal: false,
        checkFacts: false,
        checkPermissions: false,
        get canApprove() {
            return this.checkOriginal && this.checkFacts && this.checkPermissions;
        }
    }">
        <!-- Top Nav & Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('dashboard.review.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-purple-700 hover:text-purple-900 mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Antrean Review
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Peninjauan Redaksi: {{ $magazine->title }}</h1>
                <p class="text-sm text-slate-500">Periksa orisinalitas, kelayakan visual, dan berkas majalah sebelum disetujui untuk terbit.</p>
            </div>
            
            @if($magazine->pdf_path)
                <div>
                    <a href="{{ route('magazines.download', $magazine->slug) }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">
                        <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Unduh Berkas PDF Asli
                    </a>
                </div>
            @endif
        </div>

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-lg">
                <ul class="list-disc list-inside text-xs text-rose-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Magazine Details & Pages Preview (2 cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Overview Card -->
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold uppercase tracking-wider {{ $magazine->publisher->value === 'jurnalistik' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $magazine->publisher->label() }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-semibold">
                            {{ $magazine->category->name ?? 'Tanpa Kategori' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded bg-amber-100 text-amber-800 text-xs font-semibold">
                            {{ $magazine->edition }}
                        </span>
                    </div>

                    <h2 class="text-xl font-bold text-slate-900 leading-snug">{{ $magazine->title }}</h2>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-100 text-xs text-slate-600 space-y-1">
                        <div><strong>Pengunggah:</strong> {{ $magazine->user->name }} ({{ $magazine->user->email }})</div>
                        <div><strong>Waktu Kirim:</strong> {{ $magazine->updated_at->isoFormat('D MMMM Y, HH:mm') }} WITA</div>
                        <div><strong>Halaman Terdeteksi:</strong> {{ $magazine->page_count ?? '-' }} Halaman</div>
                        <div><strong>Ukuran PDF:</strong> {{ $magazine->pdf_size ? number_format($magazine->pdf_size / 1048576, 2) . ' MB' : '-' }}</div>
                        @if($magazine->credit)
                            <div><strong>Kredit Redaksi:</strong> {{ $magazine->credit }}</div>
                        @endif
                    </div>

                    <div class="text-sm text-slate-700 whitespace-pre-line leading-relaxed">
                        {{ $magazine->description }}
                    </div>
                </div>

                <!-- Converted Pages Preview -->
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <h3 class="text-sm font-bold text-slate-900">
                            Pratinjau Lembar Halaman ({{ count($pages) }} Halaman Terkonversi)
                        </h3>
                        <span class="text-xs font-medium text-slate-500">
                            Status: {{ ucfirst($magazine->conversion_status?->value ?? 'queued') }}
                        </span>
                    </div>

                    @if(count($pages) > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 max-h-[500px] overflow-y-auto p-2 bg-slate-50 rounded-lg">
                            @foreach($pages as $index => $pageUrl)
                                <div class="bg-white p-2 rounded-lg border border-slate-200 shadow-2xs flex flex-col items-center">
                                    <div class="aspect-3/4 w-full bg-slate-100 rounded overflow-hidden">
                                        <img src="{{ $pageUrl }}" alt="Halaman {{ $index + 1 }}" loading="lazy" class="w-full h-full object-cover">
                                    </div>
                                    <span class="text-[11px] font-bold text-slate-600 mt-1.5">Hal. {{ $index + 1 }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-8 text-center text-slate-400 text-xs bg-slate-50 rounded-lg">
                            Belum ada halaman yang terkonversi atau konversi sedang berlangsung di antrean queue.
                        </div>
                    @endif
                </div>

                <!-- Review Logs History Timeline -->
                @if($reviewLogs->count() > 0)
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-xs space-y-4">
                        <h3 class="text-sm font-bold text-slate-900">Riwayat Peninjauan Sebelumnya</h3>
                        <div class="space-y-3">
                            @foreach($reviewLogs as $log)
                                <div class="p-3 rounded-lg border border-slate-100 bg-slate-50/60 text-xs space-y-1">
                                    <div class="flex items-center justify-between font-semibold text-slate-800">
                                        <span>{{ $log->actor->name ?? 'Sistem' }} • {{ $log->to_status }}</span>
                                        <span class="text-slate-400 font-normal">{{ $log->created_at->diffForHumans() }}</span>
                                    </div>
                                    @if($log->note)
                                        <p class="text-slate-600 whitespace-pre-line">{{ $log->note }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right: Editorial Checklist & Decision Form (1 col) -->
            <div class="space-y-6">
                <!-- Checklist Card -->
                <div class="bg-purple-50/70 p-5 rounded-xl border border-purple-200 space-y-4">
                    <h3 class="text-sm font-bold text-purple-950 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Daftar Periksa Redaksi
                    </h3>
                    <p class="text-[11px] text-purple-800 leading-normal">
                        Seluruh poin di bawah wajib dicentang sebelum tombol <strong class="text-purple-900">Setujui & Terbitkan</strong> aktif:
                    </p>

                    <div class="space-y-2.5">
                        <label class="flex items-start gap-2.5 text-xs text-purple-950 cursor-pointer">
                            <input type="checkbox" x-model="checkOriginal" class="mt-0.5 rounded border-purple-300 text-purple-700 focus:ring-purple-600">
                            <span>Orisinalitas terverifikasi (karya orisinal atau sumber kutipan dicantumkan)</span>
                        </label>
                        <label class="flex items-start gap-2.5 text-xs text-purple-950 cursor-pointer">
                            <input type="checkbox" x-model="checkFacts" class="mt-0.5 rounded border-purple-300 text-purple-700 focus:ring-purple-600">
                            <span>Fakta & informasi benar (nama siswa/guru, edisi, dan data sudah akurat)</span>
                        </label>
                        <label class="flex items-start gap-2.5 text-xs text-purple-950 cursor-pointer">
                            <input type="checkbox" x-model="checkPermissions" class="mt-0.5 rounded border-purple-300 text-purple-700 focus:ring-purple-600">
                            <span>Izin foto siswa terpenuhi dan tidak memuat data pribadi sensitif (alamat, NIS, telp)</span>
                        </label>
                    </div>
                </div>

                <!-- Decision Form Card -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-sm font-bold text-slate-900">Keputusan Peninjauan</h3>

                    <form action="{{ route('dashboard.review.magazine.submit', $magazine) }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Decision Radio -->
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer text-xs font-semibold text-slate-800">
                                <input type="radio" name="action" value="approve" x-model="action" class="text-purple-700 focus:ring-purple-600">
                                <span>Setujui & Terbitkan Majalah</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer text-xs font-semibold text-slate-800">
                                <input type="radio" name="action" value="revision" x-model="action" class="text-purple-700 focus:ring-purple-600">
                                <span>Minta Revisi ke Penulis</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer text-xs font-semibold text-slate-800">
                                <input type="radio" name="action" value="reject" x-model="action" class="text-purple-700 focus:ring-purple-600">
                                <span>Tolak Kiriman</span>
                            </label>
                        </div>

                        <!-- Review Note / Feedback -->
                        <div>
                            <label for="note" class="block text-xs font-semibold text-slate-700">
                                Catatan / Umpan Balik Redaksi <span x-show="action !== 'approve'" class="text-rose-500">*</span>
                            </label>
                            <textarea name="note" id="note" rows="4"
                                      placeholder="Tuliskan catatan revisi atau alasan penolakan secara jelas untuk penulis..."
                                      class="mt-1 block w-full text-xs rounded-lg border-slate-300 focus:ring-purple-600 focus:border-purple-600"></textarea>
                            <p class="text-[11px] text-slate-400 mt-1" x-show="action !== 'approve'">
                                Wajib diisi bila meminta revisi atau menolak kiriman.
                            </p>
                        </div>

                        <!-- Action Submit Buttons -->
                        <div>
                            <template x-if="action === 'approve'">
                                <button type="submit" :disabled="!canApprove"
                                        class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold text-xs rounded-lg shadow-sm transition">
                                    Setujui & Terbitkan Sekarang
                                </button>
                            </template>

                            <template x-if="action === 'revision'">
                                <button type="submit"
                                        class="w-full py-2.5 px-4 bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs rounded-lg shadow-sm transition">
                                    Kirim Permintaan Revisi
                                </button>
                            </template>

                            <template x-if="action === 'reject'">
                                <button type="submit"
                                        class="w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-lg shadow-sm transition">
                                    Tolak Kiriman Majalah
                                </button>
                            </template>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>

