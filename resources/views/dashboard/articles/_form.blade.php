@php
    $isEdit = isset($article);
    $user = auth()->user();
    $canPublish = $user->role->canPublishDirectly();
@endphp

<div class="space-y-6" x-data="articleForm()">
    <!-- Status & Alerts -->
    @if($isEdit && $article->status === \App\Enums\ContentStatus::RevisionRequested)
        <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-md">
            <div class="flex items-start">
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-amber-800">Catatan Revisi dari Editor</h3>
                    <div class="mt-1 text-sm text-amber-700">
                        {{ $article->correction_note }}
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Form Left (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Judul Berita -->
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm">
                <x-input-label for="title" value="Judul Berita *" class="font-bold text-slate-800" />
                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full text-base font-medium" 
                              :value="old('title', $article->title ?? '')" required placeholder="Tuliskan judul berita yang informatif dan menarik..." />
                <p class="text-xs text-slate-500 mt-1">Minimal 3 karakter untuk draft. Judul ringkas, padat, dan akurat.</p>
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <!-- Cuplikan / Excerpt -->
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm">
                <x-input-label for="excerpt" value="Ringkasan / Cuplikan Berita *" class="font-bold text-slate-800" />
                <textarea id="excerpt" name="excerpt" rows="3" 
                          class="mt-1 block w-full border-gray-300 focus:border-purple-600 focus:ring-purple-600 rounded-md shadow-sm text-sm"
                          placeholder="Ringkasan 1-2 kalimat pengantar yang tampil di kartu berita dan media sosial...">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                <p class="text-xs text-slate-500 mt-1">Wajib saat pengiriman/penerbitan (10 - 500 karakter).</p>
                <x-input-error :messages="$errors->get('excerpt')" class="mt-2" />
            </div>

            <!-- Isi Berita / Body (Rich Text with Alpine / HTML Sanitized) -->
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <x-input-label for="body" value="Isi Berita Lengkap *" class="font-bold text-slate-800" />
                    <span class="text-[11px] text-slate-400">Dibersihkan otomatis dengan HTMLPurifier</span>
                </div>

                <!-- Simple Formatting Toolbar -->
                <div class="flex items-center gap-1 p-2 bg-slate-50 border border-slate-200 rounded-t-md border-b-0 flex-wrap">
                    <button type="button" @click="insertTag('<b>', '</b>')" class="px-2 py-1 text-xs font-bold bg-white border border-slate-200 rounded hover:bg-slate-100">B</button>
                    <button type="button" @click="insertTag('<i>', '</i>')" class="px-2 py-1 text-xs italic bg-white border border-slate-200 rounded hover:bg-slate-100">I</button>
                    <button type="button" @click="insertTag('<u>', '</u>')" class="px-2 py-1 text-xs underline bg-white border border-slate-200 rounded hover:bg-slate-100">U</button>
                    <span class="h-4 w-px bg-slate-300 mx-1"></span>
                    <button type="button" @click="insertTag('<h2>', '</h2>')" class="px-2 py-1 text-xs font-semibold bg-white border border-slate-200 rounded hover:bg-slate-100">H2</button>
                    <button type="button" @click="insertTag('<h3>', '</h3>')" class="px-2 py-1 text-xs font-semibold bg-white border border-slate-200 rounded hover:bg-slate-100">H3</button>
                    <button type="button" @click="insertTag('<blockquote>', '</blockquote>')" class="px-2 py-1 text-xs bg-white border border-slate-200 rounded hover:bg-slate-100">Kutipan</button>
                    <button type="button" @click="insertTag('<ul>\n  <li>', '</li>\n</ul>')" class="px-2 py-1 text-xs bg-white border border-slate-200 rounded hover:bg-slate-100">Daftar Poin</button>
                    <span class="h-4 w-px bg-slate-300 mx-1"></span>
                    <label class="px-2 py-1 text-xs bg-white border border-slate-200 rounded hover:bg-slate-100 cursor-pointer text-purple-700 font-medium">
                        <span>+ Sisipkan Foto Inline</span>
                        <input type="file" @change="uploadInlineImage($event)" accept="image/*" class="hidden">
                    </label>
                    <span x-show="uploading" class="text-xs text-purple-600 animate-pulse ml-2">Mengunggah gambar...</span>
                </div>

                <textarea id="body" name="body" x-ref="bodyArea" rows="16" 
                          class="block w-full border-gray-300 focus:border-purple-600 focus:ring-purple-600 rounded-b-md shadow-sm font-mono text-sm leading-relaxed"
                          placeholder="Tuliskan isi berita di sini...">{{ old('body', $article->body ?? '') }}</textarea>
                <x-input-error :messages="$errors->get('body')" class="mt-2" />
            </div>

            <!-- Sumber Informasi -->
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm">
                <x-input-label for="sources" value="Sumber Liputan / Referensi" class="font-bold text-slate-800" />
                <textarea id="sources" name="sources" rows="2" 
                          class="mt-1 block w-full border-gray-300 focus:border-purple-600 focus:ring-purple-600 rounded-md shadow-sm text-sm"
                          placeholder="Misal: Wawancara Pembina OSIS, Siaran Pers Sekolah, Humas Pariwisata...">{{ old('sources', $article->sources ?? '') }}</textarea>
                <p class="text-xs text-slate-500 mt-1">Sebutkan narasumber atau tautan referensi liputan bila ada.</p>
                <x-input-error :messages="$errors->get('sources')" class="mt-2" />
            </div>
        </div>

        <!-- Sidebar Right (1 Col) -->
        <div class="space-y-6">
            <!-- Kategori & Penerbit -->
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider pb-2 border-b">Taksonomi & Penerbit</h3>

                <!-- Kategori -->
                <div>
                    <x-input-label for="category_id" value="Kategori Berita *" />
                    <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 focus:border-purple-600 focus:ring-purple-600 rounded-md shadow-sm text-sm">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $article->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <!-- Penerbit (Jurnalistik / OSIS) -->
                <div>
                    <x-input-label for="publisher" value="Entitas Penerbit *" />
                    <select id="publisher" name="publisher" class="mt-1 block w-full border-gray-300 focus:border-purple-600 focus:ring-purple-600 rounded-md shadow-sm text-sm">
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->value }}" {{ old('publisher', $article->publisher->value ?? 'jurnalistik') === $pub->value ? 'selected' : '' }}>
                                {{ $pub->label() }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-500 mt-1">Tandai apakah liputan atas nama Ekskul Jurnalistik atau OSIS TJ STAR.</p>
                    <x-input-error :messages="$errors->get('publisher')" class="mt-2" />
                </div>

                @if($canPublish)
                    <!-- Khusus Editor/Admin: Pinned & Schedule -->
                    <div class="pt-3 border-t space-y-3">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $article->is_pinned ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-purple-700 focus:ring-purple-600">
                            <span class="text-xs font-semibold text-slate-800">Sematkan sebagai Berita Utama (Pinned)</span>
                        </label>

                        <div>
                            <x-input-label for="published_at" value="Jadwal Terbit (Opsional)" />
                            <input type="datetime-local" id="published_at" name="published_at" 
                                   value="{{ old('published_at', isset($article->published_at) ? $article->published_at->format('Y-m-d\TH:i') : '') }}"
                                   class="mt-1 block w-full border-gray-300 focus:border-purple-600 focus:ring-purple-600 rounded-md shadow-sm text-xs">
                            <p class="text-[10px] text-slate-500 mt-0.5">Kosongkan untuk langsung terbit saat disetujui.</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Gambar Unggulan / Featured Image -->
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider pb-2 border-b">Gambar Sampul Berita</h3>

                @if($isEdit && $article->featured_image)
                    <div class="rounded overflow-hidden border border-slate-200">
                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->featured_alt }}" class="w-full h-36 object-cover">
                        <span class="block text-[11px] text-center text-slate-500 p-1 bg-slate-50">Gambar Saat Ini</span>
                    </div>
                @endif

                <div>
                    <x-input-label for="featured_image" value="{{ $isEdit && $article->featured_image ? 'Ganti Gambar Unggulan' : 'Unggah Gambar Unggulan *' }}" />
                    <input id="featured_image" name="featured_image" type="file" accept="image/jpeg,image/png,image/webp" 
                           class="mt-1 block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100" />
                    <p class="text-[11px] text-slate-500 mt-1">Format: JPG, PNG, atau WebP (maks. 5 MB). Dikonversi ke WebP dan EXIF dihapus otomatis.</p>
                    <x-input-error :messages="$errors->get('featured_image')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="featured_alt" value="Teks Alternatif Gambar (Alt) *" />
                    <x-text-input id="featured_alt" name="featured_alt" type="text" class="mt-1 block w-full text-xs" 
                                  :value="old('featured_alt', $article->featured_alt ?? '')" placeholder="Deskripsikan isi visual gambar untuk pembaca disabilitas..." />
                    <x-input-error :messages="$errors->get('featured_alt')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="featured_credit" value="Kredit Foto / Fotografer" />
                    <x-text-input id="featured_credit" name="featured_credit" type="text" class="mt-1 block w-full text-xs" 
                                  :value="old('featured_credit', $article->featured_credit ?? '')" placeholder="Misal: Foto: Tim Dokumentasi Jurnalistik" />
                </div>
            </div>

            <!-- Konfirmasi Orisinalitas & Tombol Aksi -->
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider pb-2 border-b">Integritas & Simpan</h3>

                <div>
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" name="originality_confirmed" value="1" 
                               {{ old('originality_confirmed', $isEdit && $article->originality_confirmed_at ? 1 : 0) ? 'checked' : '' }}
                               class="mt-0.5 rounded border-gray-300 text-purple-700 focus:ring-purple-600">
                        <span class="text-xs text-slate-700 leading-snug">
                            Saya mengonfirmasi bahwa karya ini orisinal hasil liputan/tulisan sendiri dan tidak melanggar hak cipta pihak mana pun.
                        </span>
                    </label>
                    <x-input-error :messages="$errors->get('originality_confirmed')" class="mt-1" />
                </div>

                <div class="pt-2 space-y-2">
                    <!-- Tombol 1: Simpan Draft (Selalu ada & longgar) -->
                    <button type="submit" name="action" value="draft" 
                            class="w-full py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold rounded-md border border-slate-300 shadow-sm transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        Simpan Draft
                    </button>

                    <!-- Tombol 2: Kirim ke Editor (Validasi ketat) -->
                    @if($user->isKontributor())
                        @if($user->canSubmitArticle() || ($isEdit && $article->status === \App\Enums\ContentStatus::RevisionRequested))
                            <button type="submit" name="action" value="submit" 
                                    class="w-full py-2.5 px-4 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded-md shadow transition flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                {{ $isEdit && $article->status === \App\Enums\ContentStatus::RevisionRequested ? 'Ajukan Kembali Revisi' : 'Kirim ke Editor' }}
                            </button>
                        @else
                            <button type="button" disabled class="w-full py-2 px-3 bg-slate-200 text-slate-500 text-xs font-semibold rounded-md cursor-not-allowed">
                                Kuota Pending Penuh (3/3)
                            </button>
                        @endif
                    @endif

                    <!-- Tombol 3: Terbitkan Langsung (Editor & Admin) -->
                    @if($canPublish)
                        <button type="submit" name="action" value="publish" 
                                class="w-full py-2.5 px-4 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-md shadow transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Terbitkan Langsung
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function articleForm() {
    return {
        uploading: false,
        insertTag(openTag, closeTag) {
            const textarea = this.$refs.bodyArea;
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selected = text.substring(start, end);
            textarea.value = text.substring(0, start) + openTag + selected + closeTag + text.substring(end);
            textarea.focus();
            textarea.selectionEnd = start + openTag.length + selected.length;
        },
        async uploadInlineImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            this.uploading = true;
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');
            @if(isset($article))
                formData.append('article_id', '{{ $article->id }}');
            @endif

            try {
                const response = await fetch('{{ route('dashboard.media.upload') }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.location) {
                    const imgTag = `\n<figure class="my-4">\n  <img src="${data.location}" alt="Gambar Liputan" class="rounded-lg shadow-sm w-full">\n  <figcaption class="text-xs text-slate-500 mt-1 text-center">Keterangan foto</figcaption>\n</figure>\n`;
                    this.insertTag(imgTag, '');
                } else {
                    alert('Gagal mengunggah gambar: ' + (data.message || 'Error'));
                }
            } catch (err) {
                alert('Gagal mengunggah gambar: ' + err.message);
            } finally {
                this.uploading = false;
                event.target.value = '';
            }
        }
    };
}
</script>

