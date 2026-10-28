@props([
    'magazine' => null,
    'categories' => [],
    'publishers' => [],
])

<div class="space-y-6">
    @if (session('error'))
        <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-lg">
            <div class="flex items-center gap-2 text-rose-800 font-semibold text-sm">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-lg">
            <div class="flex items-center gap-2 text-rose-800 font-semibold text-sm">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <span>Mohon periksa kembali formulir berikut:</span>
            </div>
            <ul class="mt-2 list-disc list-inside text-xs text-rose-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Form Area (Left 2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-xs space-y-5">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-800">
                        Judul Majalah <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" required
                           value="{{ old('title', $magazine?->title) }}"
                           placeholder="Contoh: Majalah Chitra Edisi Lustrum SMK Pariwisata" 
                           class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                    <p class="text-[11px] text-slate-400 mt-1">Draf hanya mewajibkan judul minimal 3 karakter.</p>
                </div>

                <!-- Edition & Category -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edition" class="block text-sm font-semibold text-slate-800">
                            Edisi Majalah <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="edition" id="edition"
                               value="{{ old('edition', $magazine?->edition) }}"
                               placeholder="Contoh: Vol. 04 / Edisi Oktober 2026" 
                               class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-slate-800">
                            Kategori Majalah <span class="text-rose-500">*</span>
                        </label>
                        <select name="category_id" id="category_id"
                                class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                            <option value="">-- Pilih Kategori Majalah --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id', $magazine?->category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Publisher & Credit -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @php
                        $isPublisherLocked = isset($magazine) && in_array($magazine->status, [\App\Enums\ContentStatus::Pending, \App\Enums\ContentStatus::Published]) && auth()->user()->isKontributor();
                        $selectedPubId = old('publisher_id', old('publisher', $magazine->publisher_id ?? ($publishers instanceof \Illuminate\Support\Collection ? ($publishers->firstWhere('slug', 'umum')?->id ?? $publishers->first()?->id) : 3)));
                    @endphp
                    <div>
                        <label for="publisher_id" class="block text-sm font-semibold text-slate-800">
                            Diajukan ke Penerbit <span class="text-rose-500">*</span>
                        </label>
                        @if($isPublisherLocked)
                            <input type="hidden" name="publisher_id" value="{{ $magazine->publisher_id }}">
                            <select id="publisher_id" disabled
                                    class="mt-1.5 block w-full rounded-lg bg-slate-100 border-slate-300 text-slate-500 text-sm cursor-not-allowed">
                                @foreach($publishers as $pub)
                                    <option value="{{ $pub->id ?? $pub->value }}" {{ $selectedPubId == ($pub->id ?? $pub->value) ? 'selected' : '' }}>
                                        {{ $pub->name ?? ($pub->label ? $pub->label() : $pub) }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-amber-700 font-medium mt-1 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Penerbit dikunci setelah kiriman diajukan. Tarik ke draf untuk mengubah penerbit tujuan.
                            </p>
                        @else
                            <select name="publisher_id" id="publisher_id"
                                    class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                                @foreach($publishers as $pub)
                                    <option value="{{ $pub->id ?? $pub->value }}" {{ $selectedPubId == ($pub->id ?? $pub->value) ? 'selected' : '' }}>
                                        {{ $pub->name ?? ($pub->label ? $pub->label() : $pub) }} {{ isset($pub->slug) && $pub->slug === 'umum' ? '(Bawaan Penulis Mandiri)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-slate-500 mt-1">
                                Bawaan <strong>Umum</strong> untuk majalah karya siswa/guru. Pilih <strong>Chitra Vidya</strong> atau <strong>OSIS</strong> bila diterbitkan atas nama redaksi terkait.
                            </p>
                        @endif
                        <x-input-error :messages="$errors->get('publisher_id')" class="mt-1" />
                        <x-input-error :messages="$errors->get('publisher')" class="mt-1" />
                    </div>

                    <div>
                        <label for="credit" class="block text-sm font-semibold text-slate-800">
                            Kredit / Tim Redaksi Majalah
                        </label>
                        <input type="text" name="credit" id="credit"
                               value="{{ old('credit', $magazine?->credit) }}"
                               placeholder="Contoh: Tim Redaksi Jurnalistik Chitra Vidya" 
                               class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-800">
                        Deskripsi / Sinopsis Majalah <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="description" id="description" rows="4"
                              placeholder="Tuliskan gambaran umum dan rubrik utama dalam edisi majalah ini (minimal 20 karakter)..." 
                              class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">{{ old('description', $magazine?->description) }}</textarea>
                </div>
            </div>

            <!-- PDF Upload Section -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    Berkas PDF Majalah
                </h3>
                
                @if($magazine && $magazine->pdf_path)
                    <div class="p-3 bg-purple-50 border border-purple-200 rounded-lg flex items-center justify-between text-xs text-purple-900">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-700" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                            <div>
                                <span class="font-bold">Berkas PDF tersimpan:</span> 
                                <span>{{ $magazine->page_count ?? '-' }} Halaman ({{ number_format(($magazine->pdf_size ?? 0) / 1048576, 2) }} MB)</span>
                            </div>
                        </div>
                        <span class="text-purple-600 font-medium">Unggah berkas baru untuk mengganti</span>
                    </div>
                @endif

                <div>
                    <label for="pdf_file" class="block text-sm font-semibold text-slate-800">
                        Pilih Berkas PDF <span class="text-rose-500">{{ $magazine?->pdf_path ? '' : '*' }}</span>
                    </label>
                    <input type="file" name="pdf_file" id="pdf_file" accept="application/pdf"
                           class="mt-1.5 block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-100 file:text-purple-800 hover:file:bg-purple-200">
                    <p class="text-[11px] text-slate-400 mt-1.5">
                        Maksimal 50 MB, maksimal 120 halaman. Berkas disimpan aman di disk privat dan otomatis dikonversi ke gambar WebP untuk pembaca flipbook.
                    </p>
                </div>

                <div class="pt-2">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="allow_download" value="1" 
                               {{ old('allow_download', $magazine?->allow_download ?? true) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-purple-700 focus:ring-purple-600 h-4 w-4">
                        <span class="text-xs font-semibold text-slate-700">
                            Izinkan pengunjung mengunduh berkas PDF asli
                        </span>
                    </label>
                    <p class="text-[11px] text-slate-400 pl-6">
                        Bila tidak dicentang, pengunjung hanya dapat membaca melalui flipbook di browser tanpa tombol unduh.
                    </p>
                </div>
            </div>
        </div>

        <!-- Sidebar / Publishing Meta (Right col) -->
        <div class="space-y-6">
            <!-- Cover Image Card -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-sm font-bold text-slate-900">Sampul Majalah</h3>
                
                @if($magazine && $magazine->cover_image)
                    <div class="aspect-3/4 rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                        <img src="{{ asset('storage/' . $magazine->cover_image) }}" alt="Sampul {{ $magazine->title }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <div>
                    <label for="cover_image" class="block text-xs font-semibold text-slate-700">
                        Unggah Sampul Kustom
                    </label>
                    <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/webp"
                           class="mt-1 block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    <p class="text-[11px] text-slate-400 mt-1">
                        Opsional. Jika dikosongkan, halaman pertama PDF akan otomatis dijadikan sampul.
                    </p>
                </div>
            </div>

            <!-- Originality Agreement -->
            <div class="bg-purple-50/60 p-4 rounded-xl border border-purple-200 space-y-3">
                <h4 class="text-xs font-bold text-purple-900 uppercase tracking-wider">Pernyataan Orisinalitas</h4>
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="originality_confirmed" value="1" required
                           {{ old('originality_confirmed', $magazine?->originality_confirmed_at ? '1' : '') ? 'checked' : '' }}
                           class="mt-0.5 rounded border-slate-300 text-purple-700 focus:ring-purple-600 h-4 w-4">
                    <span class="text-xs text-purple-900 font-medium leading-relaxed">
                        Saya menyatakan isi majalah, foto, dan tulisan adalah karya orisinal atau telah memperoleh izin hak cipta dan persetujuan pihak terkait.
                    </span>
                </label>
            </div>

            <!-- Submit Action Box -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-slate-900">Aksi Publikasi</h3>

                <!-- Submit / Send to review -->
                <button type="submit" name="action" value="submit"
                        class="w-full py-2.5 px-4 bg-purple-700 hover:bg-purple-800 text-white font-bold text-sm rounded-lg shadow-sm transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Kirim ke Redaksi
                </button>

                <!-- Direct Publish for Editor & Admin -->
                @if(auth()->user()->role->canPublishDirectly())
                    <button type="submit" name="action" value="publish"
                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-lg shadow-sm transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Terbitkan Langsung
                    </button>
                @endif

                <!-- Save Draft -->
                <button type="submit" name="action" value="draft"
                        class="w-full py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-lg transition">
                    Simpan Draf
                </button>

                <div class="text-[11px] text-slate-400 text-center pt-1">
                    Batas kuota kontributor: maksimal 1 kiriman berstatus pending.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pdfInput = document.getElementById('pdf_file');
    if (pdfInput) {
        pdfInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.size > 50 * 1024 * 1024) {
                alert('Ukuran berkas PDF (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB) melebihi batas maksimal 50 MB. Silakan kompresi berkas PDF Anda terlebih dahulu.');
                this.value = '';
            }
        });
    }

    const coverInput = document.getElementById('cover_image');
    if (coverInput) {
        coverInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.size > 5 * 1024 * 1024) {
                alert('Ukuran sampul gambar (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB) melebihi batas maksimal 5 MB.');
                this.value = '';
            }
        });
    }
});
</script>

