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

            <!-- Isi Berita / Body (Rich Text Visual WYSIWYG + HTML Sanitized) -->
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm relative">
                <!-- Sticky Header & Toolbar Wrapper (Terkunci tepat di bawah topbar saat teks discroll) -->
                <div class="sticky top-16 z-20 bg-white pt-1 pb-1 -mx-5 px-5 border-b border-slate-100 shadow-xs">
                    <div class="flex items-center justify-between mb-2">
                        <x-input-label for="body" value="Isi Berita Lengkap *" class="font-bold text-slate-800" />
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] text-slate-400">Dibersihkan otomatis dengan HTMLPurifier</span>
                            <div class="inline-flex rounded-md shadow-sm border border-slate-200 bg-slate-50 p-0.5">
                                <button type="button" @click="toggleMode('visual')" 
                                        :class="mode === 'visual' ? 'bg-purple-700 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                        class="px-2 py-1 text-xs rounded transition flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Visual (Word)
                                </button>
                                <button type="button" @click="toggleMode('code')" 
                                        :class="mode === 'code' ? 'bg-purple-700 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                        class="px-2 py-1 text-xs rounded transition flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                    Kode HTML
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Formatting Toolbar Lengkap Ala Word -->
                    <div class="flex items-center gap-1 p-2 bg-slate-50 border border-slate-200 rounded-t-md border-b-0 flex-wrap text-xs">
                        <!-- Riwayat: Undo & Redo -->
                        <div class="inline-flex rounded border border-slate-200 bg-white">
                            <button type="button" @click="formatDoc('undo')" class="px-2 py-1 hover:bg-slate-100 border-r border-slate-200 text-slate-700" title="Urungkan (Undo - Ctrl+Z)">↺</button>
                            <button type="button" @click="formatDoc('redo')" class="px-2 py-1 hover:bg-slate-100 text-slate-700" title="Ulangi (Redo - Ctrl+Y)">↻</button>
                        </div>

                        <span class="h-4 w-px bg-slate-300 mx-0.5"></span>

                        <!-- Gaya Karakter: Bold, Italic, Underline, Strike -->
                        <div class="inline-flex rounded border border-slate-200 bg-white">
                            <button type="button" @click="formatDoc('bold')" class="px-2 py-1 font-bold hover:bg-slate-100 border-r border-slate-200 text-slate-800" title="Tebal (Ctrl+B)">B</button>
                            <button type="button" @click="formatDoc('italic')" class="px-2 py-1 italic hover:bg-slate-100 border-r border-slate-200 text-slate-800" title="Miring (Ctrl+I)">I</button>
                            <button type="button" @click="formatDoc('underline')" class="px-2 py-1 underline hover:bg-slate-100 border-r border-slate-200 text-slate-800" title="Garis Bawah (Ctrl+U)">U</button>
                            <button type="button" @click="formatDoc('strikeThrough')" class="px-2 py-1 line-through hover:bg-slate-100 text-slate-800" title="Coret Teks">S</button>
                        </div>

                        <span class="h-4 w-px bg-slate-300 mx-0.5"></span>

                        <!-- Heading & Kutipan -->
                        <div class="inline-flex rounded border border-slate-200 bg-white">
                            <button type="button" @click="formatDoc('formatBlock', '<p>')" class="px-2 py-1 font-medium hover:bg-slate-100 border-r border-slate-200 text-slate-700" title="Paragraf Normal">P</button>
                            <button type="button" @click="formatDoc('formatBlock', '<h2>')" class="px-2 py-1 font-bold hover:bg-slate-100 border-r border-slate-200 text-slate-800" title="Heading 2">H2</button>
                            <button type="button" @click="formatDoc('formatBlock', '<h3>')" class="px-2 py-1 font-semibold hover:bg-slate-100 border-r border-slate-200 text-slate-800" title="Heading 3">H3</button>
                            <button type="button" @click="formatDoc('formatBlock', '<blockquote>')" class="px-2 py-1 italic hover:bg-slate-100 text-slate-700" title="Kutipan (Blockquote)">❝</button>
                        </div>

                        <span class="h-4 w-px bg-slate-300 mx-0.5"></span>

                        <!-- Perataan Teks (Alignment) -->
                        <div class="inline-flex rounded border border-slate-200 bg-white">
                            <button type="button" @click="formatDoc('justifyLeft')" class="px-2 py-1 hover:bg-slate-100 border-r border-slate-200 text-slate-700" title="Rata Kiri">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h14"/></svg>
                            </button>
                            <button type="button" @click="formatDoc('justifyCenter')" class="px-2 py-1 hover:bg-slate-100 border-r border-slate-200 text-slate-700" title="Rata Tengah">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M7 12h10M5 18h14"/></svg>
                            </button>
                            <button type="button" @click="formatDoc('justifyRight')" class="px-2 py-1 hover:bg-slate-100 border-r border-slate-200 text-slate-700" title="Rata Kanan">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M10 12h10M6 18h14"/></svg>
                            </button>
                            <button type="button" @click="formatDoc('justifyFull')" class="px-2 py-1 hover:bg-slate-100 text-slate-700" title="Rata Kiri-Kanan (Justify)">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </button>
                        </div>

                        <span class="h-4 w-px bg-slate-300 mx-0.5"></span>

                        <!-- Daftar & Garis -->
                        <div class="inline-flex rounded border border-slate-200 bg-white">
                            <button type="button" @click="formatDoc('insertUnorderedList')" class="px-2 py-1 hover:bg-slate-100 border-r border-slate-200 text-slate-700" title="Daftar Poin (Bullets)">• List</button>
                            <button type="button" @click="formatDoc('insertOrderedList')" class="px-2 py-1 hover:bg-slate-100 border-r border-slate-200 text-slate-700" title="Daftar Nomor (Numbered)">1. List</button>
                            <button type="button" @click="formatDoc('insertHorizontalRule')" class="px-2 py-1 hover:bg-slate-100 text-slate-700" title="Garis Pembatas (HR)">― Garis</button>
                        </div>

                        <span class="h-4 w-px bg-slate-300 mx-0.5"></span>

                        <!-- Tautan & Bersihkan Format -->
                        <div class="inline-flex rounded border border-slate-200 bg-white">
                            <button type="button" @click="formatDoc('createLink')" class="px-2 py-1 hover:bg-slate-100 border-r border-slate-200 text-purple-700 font-semibold" title="Sisipkan Link Tautan">🔗 Link</button>
                            <button type="button" @click="formatDoc('unlink')" class="px-2 py-1 hover:bg-slate-100 border-r border-slate-200 text-slate-600" title="Hapus Link">✕</button>
                            <button type="button" @click="formatDoc('removeFormat')" class="px-2 py-1 hover:bg-slate-100 text-slate-600" title="Hapus Format (Clear)">🧹 Bersihkan</button>
                        </div>

                        <span class="h-4 w-px bg-slate-300 mx-0.5"></span>

                        <!-- Sisipkan Foto Inline -->
                        <label @mousedown="saveSelection()"
                               class="px-2.5 py-1 text-xs bg-purple-50 border border-purple-300 rounded hover:bg-purple-100 cursor-pointer text-purple-700 font-bold flex items-center gap-1 transition shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>+ Sisipkan Foto Inline</span>
                            <input type="file" @change="uploadInlineImage($event)" accept="image/*" class="hidden">
                        </label>
                        <span x-show="uploading" class="text-xs text-purple-600 animate-pulse ml-2 font-medium">Mengunggah gambar...</span>
                    </div>

                    <!-- Floating Toolbar Pengaturan Gambar (Muncul saat foto diklik) -->
                    <div x-show="selectedImage" 
                         x-cloak
                         class="flex items-center gap-2 p-2.5 bg-purple-900 text-white rounded-none border-x border-purple-950 flex-wrap text-xs shadow-md">
                        <span class="font-bold flex items-center gap-1 text-amber-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Ubah Ukuran Foto:
                        </span>

                        <!-- Tombol Perkecil & Perbesar Presisi -->
                        <button type="button" @click="resizeSelectedImage(-10)" class="px-2 py-1 bg-white/10 hover:bg-white/20 rounded font-bold border border-white/20 flex items-center gap-1" title="Perkecil 10%">
                            <span>➖ Perkecil</span>
                        </button>
                        <button type="button" @click="resizeSelectedImage(10)" class="px-2 py-1 bg-white/10 hover:bg-white/20 rounded font-bold border border-white/20 flex items-center gap-1" title="Perbesar 10%">
                            <span>➕ Perbesar</span>
                        </button>

                        <!-- Preset Ukuran Cepat -->
                        <div class="inline-flex rounded border border-white/20 overflow-hidden">
                            <button type="button" @click="setImageWidth('25%')" :class="currentImageWidth === '25%' ? 'bg-amber-400 text-slate-900 font-bold' : 'hover:bg-white/10 text-white'" class="px-2 py-1 text-[11px] border-r border-white/20">25%</button>
                            <button type="button" @click="setImageWidth('50%')" :class="currentImageWidth === '50%' ? 'bg-amber-400 text-slate-900 font-bold' : 'hover:bg-white/10 text-white'" class="px-2 py-1 text-[11px] border-r border-white/20">50%</button>
                            <button type="button" @click="setImageWidth('75%')" :class="currentImageWidth === '75%' ? 'bg-amber-400 text-slate-900 font-bold' : 'hover:bg-white/10 text-white'" class="px-2 py-1 text-[11px] border-r border-white/20">75%</button>
                            <button type="button" @click="setImageWidth('100%')" :class="currentImageWidth === '100%' ? 'bg-amber-400 text-slate-900 font-bold' : 'hover:bg-white/10 text-white'" class="px-2 py-1 text-[11px]">100%</button>
                        </div>

                        <!-- Slider Persentase Bebas (Seperti di Word) -->
                        <div class="flex items-center gap-1.5 bg-white/10 px-2 py-1 rounded border border-white/20">
                            <span class="text-[11px] text-purple-200">Geser:</span>
                            <input type="range" min="15" max="100" step="5" 
                                   :value="parseInt(currentImageWidth) || 100" 
                                   @input="setImageWidth($event.target.value + '%')" 
                                   class="w-20 sm:w-28 accent-amber-400 cursor-pointer">
                            <span class="text-[11px] font-mono font-bold text-amber-300 w-10 text-right" x-text="currentImageWidth || '100%'"></span>
                        </div>

                        <span class="h-4 w-px bg-white/30 mx-1 hidden sm:inline-block"></span>

                        <!-- Perataan Posisi Gambar -->
                        <div class="flex items-center gap-1">
                            <span class="text-[11px] text-purple-200">Posisi:</span>
                            <button type="button" @click="setImageAlign('left')" class="px-2 py-1 bg-white/10 hover:bg-white/20 rounded border border-white/20" title="Rata Kiri">⬅️ Kiri</button>
                            <button type="button" @click="setImageAlign('center')" class="px-2 py-1 bg-white/10 hover:bg-white/20 rounded border border-white/20" title="Di Tengah">⏺️ Tengah</button>
                            <button type="button" @click="setImageAlign('right')" class="px-2 py-1 bg-white/10 hover:bg-white/20 rounded border border-white/20" title="Rata Kanan">➡️ Kanan</button>
                        </div>

                        <!-- Tombol Hapus Gambar -->
                        <button type="button" @click="deleteSelectedImage()" class="ml-auto px-2 py-1 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded flex items-center gap-1 transition" title="Hapus foto ini">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Hapus</span>
                        </button>
                        <button type="button" @click="deselectImage()" class="px-1.5 py-1 text-purple-300 hover:text-white" title="Tutup Toolbar Foto">✕</button>
                    </div>
                </div>

                <!-- Visual WYSIWYG Editor Container (Batas tinggi kompak ~380px & scroll internal) -->
                <div x-show="mode === 'visual'" 
                     x-ref="visualEditor" 
                     contenteditable="true"
                     class="visual-editor block w-full h-[380px] sm:h-[400px] overflow-y-auto p-4 bg-white border border-gray-300 rounded-b-md shadow-xs focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-purple-600 text-slate-800 leading-relaxed text-base"
                     placeholder="Tuliskan isi berita di sini..."></div>

                <!-- Fallback Code Textarea (Batas tinggi kompak ~380px & scroll internal) -->
                <textarea id="body" name="body" x-ref="bodyArea" rows="14" 
                          x-show="mode === 'code'"
                          class="block w-full h-[380px] sm:h-[400px] overflow-y-auto border-gray-300 focus:border-purple-600 focus:ring-purple-600 rounded-b-md shadow-xs font-mono text-sm leading-relaxed"
                          placeholder="Tuliskan isi berita di sini...">{{ old('body', $article->body ?? '') }}</textarea>

                <p class="text-[11px] text-slate-500 mt-2 flex items-center justify-between">
                    <span>💡 <b>Tips:</b> Klik foto di dalam area editor untuk memperbesar, memperkecil, atau menggeser posisinya seperti di Microsoft Word.</span>
                </p>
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

                <!-- Penerbit Tujuan -->
                @php
                    $isPublisherLocked = isset($article) && in_array($article->status, [\App\Enums\ContentStatus::Pending, \App\Enums\ContentStatus::Published]) && auth()->user()->isKontributor();
                    $selectedPubId = old('publisher_id', old('publisher', $article->publisher_id ?? ($publishers->firstWhere('slug', 'umum')?->id ?? $publishers->first()?->id)));
                @endphp
                <div>
                    <x-input-label for="publisher_id" value="Diajukan ke Penerbit *" />
                    @if($isPublisherLocked)
                        <input type="hidden" name="publisher_id" value="{{ $article->publisher_id }}">
                        <select id="publisher_id" disabled class="mt-1 block w-full bg-slate-100 border-gray-300 text-slate-500 rounded-md shadow-sm text-sm cursor-not-allowed">
                            @foreach($publishers as $pub)
                                <option value="{{ $pub->id }}" {{ $selectedPubId == $pub->id ? 'selected' : '' }}>
                                    {{ $pub->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-amber-700 font-medium mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Penerbit dikunci setelah kiriman diajukan. Tarik ke draf untuk mengubah penerbit tujuan.
                        </p>
                    @else
                        <select id="publisher_id" name="publisher_id" class="mt-1 block w-full border-gray-300 focus:border-purple-600 focus:ring-purple-600 rounded-md shadow-sm text-sm">
                            @foreach($publishers as $pub)
                                <option value="{{ $pub->id }}" {{ $selectedPubId == $pub->id ? 'selected' : '' }}>
                                    {{ $pub->name }} {{ $pub->isUmum() ? '(Bawaan Penulis Mandiri)' : '(Pengajuan Redaksi)' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Bawaan <strong>Umum</strong> untuk tulisan siswa/guru biasa. Pilih <strong>Chitra Vidya</strong> atau <strong>OSIS</strong> bila ditujukan untuk publikasi resmi redaksi tersebut.
                        </p>
                    @endif
                    <x-input-error :messages="$errors->get('publisher_id')" class="mt-2" />
                    <x-input-error :messages="$errors->get('publisher')" class="mt-1" />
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

<style>
.visual-editor {
    font-family: 'Merriweather', Georgia, serif;
    font-size: 1.05rem;
    line-height: 1.85;
}
.visual-editor p {
    margin-bottom: 1.25rem;
}
.visual-editor h2 {
    font-family: ui-sans-serif, system-ui, sans-serif;
    font-size: 1.5rem;
    font-weight: 800;
    color: #0f172a;
    margin-top: 1.75rem;
    margin-bottom: 0.75rem;
}
.visual-editor h3 {
    font-family: ui-sans-serif, system-ui, sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
    margin-top: 1.5rem;
    margin-bottom: 0.5rem;
}
.visual-editor blockquote {
    border-left: 4px solid #7c1fa0;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #475569;
    background-color: #faf5ff;
    padding-top: 0.5rem;
    padding-bottom: 0.5rem;
    border-radius: 0 0.375rem 0.375rem 0;
}
.visual-editor ul {
    list-style-type: disc;
    margin-left: 1.5rem;
    margin-bottom: 1.25rem;
}
.visual-editor ol {
    list-style-type: decimal;
    margin-left: 1.5rem;
    margin-bottom: 1.25rem;
}
.visual-editor figure {
    margin: 1.75rem 0;
    clear: both;
}
.visual-editor figure img {
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    transition: outline 0.15s ease-in-out;
    cursor: pointer;
}
.visual-editor figure img.is-selected {
    outline: 3px solid #7c1fa0 !important;
    outline-offset: 3px;
    box-shadow: 0 0 0 6px rgba(124, 31, 160, 0.2);
}
.visual-editor figcaption {
    font-family: ui-sans-serif, system-ui, sans-serif;
    font-size: 0.8rem;
    color: #64748b;
    margin-top: 0.5rem;
    text-align: center;
    font-style: italic;
}
.visual-editor::-webkit-scrollbar,
textarea#body::-webkit-scrollbar {
    width: 8px;
}
.visual-editor::-webkit-scrollbar-track,
textarea#body::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}
.visual-editor::-webkit-scrollbar-thumb,
textarea#body::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.visual-editor::-webkit-scrollbar-thumb:hover,
textarea#body::-webkit-scrollbar-thumb:hover {
    background: #7c1fa0;
}
</style>

<script>
function articleForm() {
    return {
        mode: 'visual',
        uploading: false,
        selectedImage: null,
        currentImageWidth: '100%',
        savedRange: null,

        saveSelection() {
            if (this.mode !== 'visual') return;
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0) {
                const range = sel.getRangeAt(0);
                if (this.$refs.visualEditor && this.$refs.visualEditor.contains(range.commonAncestorContainer)) {
                    this.savedRange = range.cloneRange();
                }
            }
        },

        init() {
            // Muat isi teks awal ke editor visual
            const initialHtml = this.$refs.bodyArea.value;
            this.$refs.visualEditor.innerHTML = initialHtml;

            // Simpan posisi kursor secara realtime di editor visual
            const updateSelection = () => {
                this.saveSelection();
            };
            this.$refs.visualEditor.addEventListener('keyup', updateSelection);
            this.$refs.visualEditor.addEventListener('mouseup', updateSelection);
            this.$refs.visualEditor.addEventListener('touchend', updateSelection);
            this.$refs.visualEditor.addEventListener('input', updateSelection);

            // Klik gambar untuk menampilkan toolbar format ukuran
            this.$refs.visualEditor.addEventListener('click', (e) => {
                if (e.target.tagName === 'IMG') {
                    this.selectImage(e.target);
                } else if (!e.target.closest('button') && !e.target.closest('input')) {
                    this.deselectImage();
                }
            });

            // Sinkronisasi otomatis ke textarea saat pengguna mengetik
            this.$refs.visualEditor.addEventListener('input', () => {
                this.syncContent();
            });

            // Pastikan textarea selalu sinkron sebelum form dikirim
            const form = this.$refs.bodyArea.closest('form');
            if (form) {
                form.addEventListener('submit', () => {
                    this.syncContent();
                });
            }
        },

        toggleMode(newMode) {
            if (newMode === this.mode) return;
            if (newMode === 'code') {
                this.syncContent();
                this.deselectImage();
                this.mode = 'code';
            } else {
                this.$refs.visualEditor.innerHTML = this.$refs.bodyArea.value;
                this.mode = 'visual';
            }
        },

        syncContent() {
            if (this.mode === 'visual') {
                // Bersihkan outline sementara sebelum membaca HTML
                if (this.selectedImage) {
                    this.selectedImage.classList.remove('is-selected');
                }
                this.$refs.bodyArea.value = this.$refs.visualEditor.innerHTML.trim();
                if (this.selectedImage) {
                    this.selectedImage.classList.add('is-selected');
                }
            } else {
                this.$refs.visualEditor.innerHTML = this.$refs.bodyArea.value;
            }
        },

        selectImage(img) {
            if (this.selectedImage) {
                this.selectedImage.classList.remove('is-selected');
            }
            this.selectedImage = img;
            img.classList.add('is-selected');

            // Deteksi lebar aktif (style width atau attribute width)
            let w = img.style.width || img.getAttribute('width') || '100%';
            if (w.endsWith('%')) {
                this.currentImageWidth = w;
            } else if (w.endsWith('px')) {
                // Konversi px ke estimasi persentase container
                const containerW = this.$refs.visualEditor.clientWidth || 700;
                const percent = Math.min(100, Math.round((parseInt(w) / containerW) * 100));
                this.currentImageWidth = percent + '%';
            } else {
                this.currentImageWidth = '100%';
            }
        },

        deselectImage() {
            if (this.selectedImage) {
                this.selectedImage.classList.remove('is-selected');
                this.selectedImage = null;
            }
        },

        setImageWidth(width) {
            if (!this.selectedImage) return;
            this.selectedImage.style.width = width;
            this.selectedImage.setAttribute('width', width);
            this.currentImageWidth = width;

            const figure = this.selectedImage.closest('figure');
            if (figure) {
                // Pastikan figure tidak membatasi ukuran gambar
                if (figure.style.textAlign === 'center' || !figure.style.textAlign) {
                    this.selectedImage.style.margin = '0 auto';
                    this.selectedImage.style.display = 'block';
                }
            }
            this.syncContent();
        },

        resizeSelectedImage(delta) {
            if (!this.selectedImage) return;
            let current = parseInt(this.currentImageWidth) || 100;
            let next = Math.min(100, Math.max(15, current + delta));
            this.setImageWidth(next + '%');
        },

        setImageAlign(align) {
            if (!this.selectedImage) return;
            const figure = this.selectedImage.closest('figure');
            if (figure) {
                if (align === 'center') {
                    figure.style.float = 'none';
                    figure.style.textAlign = 'center';
                    figure.style.margin = '1.75rem auto';
                    this.selectedImage.style.margin = '0 auto';
                    this.selectedImage.style.display = 'block';
                } else if (align === 'left') {
                    figure.style.float = 'left';
                    figure.style.textAlign = 'left';
                    figure.style.margin = '0.5rem 1.5rem 1rem 0';
                    this.selectedImage.style.display = 'inline-block';
                    this.selectedImage.style.margin = '0';
                } else if (align === 'right') {
                    figure.style.float = 'right';
                    figure.style.textAlign = 'right';
                    figure.style.margin = '0.5rem 0 1rem 1.5rem';
                    this.selectedImage.style.display = 'inline-block';
                    this.selectedImage.style.margin = '0';
                }
            } else {
                if (align === 'center') {
                    this.selectedImage.style.display = 'block';
                    this.selectedImage.style.margin = '1.5rem auto';
                    this.selectedImage.style.float = 'none';
                } else if (align === 'left') {
                    this.selectedImage.style.float = 'left';
                    this.selectedImage.style.margin = '0.5rem 1rem 1rem 0';
                } else if (align === 'right') {
                    this.selectedImage.style.float = 'right';
                    this.selectedImage.style.margin = '0.5rem 0 1rem 1rem';
                }
            }
            this.syncContent();
        },

        deleteSelectedImage() {
            if (!this.selectedImage) return;
            const figure = this.selectedImage.closest('figure');
            if (figure) {
                figure.remove();
            } else {
                this.selectedImage.remove();
            }
            this.selectedImage = null;
            this.syncContent();
        },

        formatDoc(cmd, value = null) {
            if (this.mode === 'visual') {
                this.$refs.visualEditor.focus();
                if (cmd === 'createLink') {
                    const url = prompt('Masukkan tautan URL (contoh: https://smkpariwisatatriatmajayabadung.sch.id):', 'https://');
                    if (url && url !== 'https://') {
                        document.execCommand('createLink', false, url);
                    }
                } else {
                    document.execCommand(cmd, false, value);
                }
                this.syncContent();
            } else {
                if (cmd === 'bold') this.insertTag('<b>', '</b>');
                else if (cmd === 'italic') this.insertTag('<i>', '</i>');
                else if (cmd === 'underline') this.insertTag('<u>', '</u>');
                else if (cmd === 'strikeThrough') this.insertTag('<s>', '</s>');
                else if (cmd === 'formatBlock' && value === '<p>') this.insertTag('<p>', '</p>');
                else if (cmd === 'formatBlock' && value === '<h2>') this.insertTag('<h2>', '</h2>');
                else if (cmd === 'formatBlock' && value === '<h3>') this.insertTag('<h3>', '</h3>');
                else if (cmd === 'formatBlock' && value === '<blockquote>') this.insertTag('<blockquote>', '</blockquote>');
                else if (cmd === 'insertUnorderedList') this.insertTag('<ul>\n  <li>', '</li>\n</ul>');
                else if (cmd === 'insertOrderedList') this.insertTag('<ol>\n  <li>', '</li>\n</ol>');
                else if (cmd === 'insertHorizontalRule') this.insertTag('\n<hr>\n', '');
                else if (cmd === 'justifyLeft') this.insertTag('<p style="text-align: left;">', '</p>');
                else if (cmd === 'justifyCenter') this.insertTag('<p style="text-align: center;">', '</p>');
                else if (cmd === 'justifyRight') this.insertTag('<p style="text-align: right;">', '</p>');
                else if (cmd === 'justifyFull') this.insertTag('<p style="text-align: justify;">', '</p>');
                else if (cmd === 'createLink') {
                    const url = prompt('Masukkan tautan URL:', 'https://');
                    if (url && url !== 'https://') this.insertTag(`<a href="${url}" target="_blank">`, '</a>');
                }
            }
        },

        insertTag(openTag, closeTag) {
            const textarea = this.$refs.bodyArea;
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selected = text.substring(start, end);
            textarea.value = text.substring(0, start) + openTag + selected + closeTag + text.substring(end);
            textarea.focus();
            textarea.selectionEnd = start + openTag.length + selected.length;
            this.syncContent();
        },

        insertHtmlAtCursor(html, imgUrl) {
            this.$refs.visualEditor.focus();
            let sel = window.getSelection();

            // Pulihkan posisi kursor terakhir yang disimpan pengguna
            if (this.savedRange) {
                sel.removeAllRanges();
                sel.addRange(this.savedRange);
            }

            let inserted = false;

            if (sel && sel.rangeCount > 0) {
                const range = sel.getRangeAt(0);
                if (this.$refs.visualEditor.contains(range.commonAncestorContainer)) {
                    range.deleteContents();

                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = html;
                    const frag = document.createDocumentFragment();
                    let node, lastNode;
                    while ((node = tempDiv.firstChild)) {
                        lastNode = frag.appendChild(node);
                    }

                    range.insertNode(frag);
                    inserted = true;

                    if (lastNode) {
                        const newRange = document.createRange();
                        newRange.setStartAfter(lastNode);
                        newRange.collapse(true);
                        sel.removeAllRanges();
                        sel.addRange(newRange);
                        this.savedRange = newRange.cloneRange();
                    }
                }
            }

            // Fallback: Jika kursor tidak terdeteksi, sisipkan di akhir editor (BUKAN di paling atas)
            if (!inserted) {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;
                while (tempDiv.firstChild) {
                    this.$refs.visualEditor.appendChild(tempDiv.firstChild);
                }
            }

            this.syncContent();

            // Otomatis pilih gambar baru yang baru saja diunggah dan scroll ke posisi foto
            const newImg = this.$refs.visualEditor.querySelector(`img[src="${imgUrl}"]`);
            if (newImg) {
                this.selectImage(newImg);
                setTimeout(() => {
                    newImg.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 100);
            }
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
                    const imgHtml = `\n<figure class="my-6" style="text-align: center;">\n  <img src="${data.location}" alt="Gambar Liputan" style="width: 75%; max-width: 100%; display: block; margin: 0 auto;" class="rounded-lg shadow-sm">\n  <figcaption class="text-xs text-slate-500 mt-2 text-center italic">Klik di sini untuk menulis keterangan foto...</figcaption>\n</figure><p><br></p>\n`;
                    if (this.mode === 'visual') {
                        this.insertHtmlAtCursor(imgHtml, data.location);
                    } else {
                        this.insertTag(imgHtml, '');
                    }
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

