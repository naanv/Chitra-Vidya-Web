<x-dashboard-layout>
    <x-slot name="header">
        Tinjau Naskah: {{ Str::limit($article->title, 40) }}
    </x-slot>

    <div class="max-w-6xl mx-auto space-y-6">
        <div class="flex items-center justify-between pb-4 border-b">
            <div>
                <a href="{{ route('dashboard.review.index') }}" class="text-xs text-purple-700 hover:text-purple-900 font-semibold">
                    &larr; Kembali ke Meja Redaksi
                </a>
                <h2 class="text-xl font-bold text-slate-900 mt-1">Pemeriksaan Naskah Berita</h2>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                Status: Menunggu Review
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Article Preview (2 Cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Metadata Card -->
                <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm space-y-3">
                    <div class="flex items-center gap-2 flex-wrap text-xs">
                        <span class="px-2 py-0.5 rounded font-bold {{ $article->publisher === \App\Enums\Publisher::Osis ? 'bg-sky-100 text-sky-800' : 'bg-purple-100 text-purple-800' }}">
                            {{ $article->publisher->label() }}
                        </span>
                        <span class="text-slate-500">&bull;</span>
                        <span class="text-slate-700 font-semibold">{{ $article->category->name ?? 'Tanpa Kategori' }}</span>
                        <span class="text-slate-500">&bull;</span>
                        <span class="text-slate-500">Diajukan: {{ $article->updated_at->format('d M Y, H:i') }}</span>
                    </div>

                    <h1 class="text-2xl font-bold text-slate-900 leading-tight">
                        {{ $article->title }}
                    </h1>

                    <p class="text-sm text-slate-600 italic bg-slate-50 p-3 rounded border border-slate-100">
                        "{{ $article->excerpt }}"
                    </p>
                </div>

                <!-- Featured Image -->
                @if($article->featured_image)
                    <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-sm">
                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->featured_alt }}" class="w-full h-80 object-cover rounded-md">
                        <div class="flex items-center justify-between text-xs text-slate-500 mt-2">
                            <span>Alt: {{ $article->featured_alt }}</span>
                            @if($article->featured_credit)
                                <span>Kredit: {{ $article->featured_credit }}</span>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Article Body Content -->
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm prose max-w-none text-slate-800 leading-relaxed text-sm">
                    {!! $article->body !!}
                </div>

                @if($article->sources)
                    <div class="bg-white p-4 rounded-lg border border-slate-200 text-xs text-slate-600">
                        <span class="font-bold block text-slate-800 mb-1">Sumber / Referensi Liputan:</span>
                        {{ $article->sources }}
                    </div>
                @endif
            </div>

            <!-- Review Actions & Decision (1 Col) -->
            <div class="space-y-6">
                <!-- Penulis Info -->
                <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider pb-2 border-b">Identitas Penulis</h3>
                    <div>
                        <div class="text-sm font-bold text-slate-900">{{ $article->user->name }}</div>
                        <div class="text-xs text-slate-500">{{ $article->user->email }}</div>
                        <div class="text-xs text-purple-700 font-medium mt-1">
                            {{ $article->user->tipe_akun->label() }} &bull; {{ $article->user->kelas_atau_mapel }}
                        </div>
                    </div>
                    <div class="pt-2 text-[11px] text-emerald-700 bg-emerald-50 p-2 rounded border border-emerald-200">
                        ✓ Orisinalitas telah dikonfirmasi pada {{ $article->originality_confirmed_at?->format('d M Y, H:i') ?: '-' }}
                    </div>
                </div>

                <!-- Decision Form -->
                <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm space-y-4" x-data="{ decision: 'approve' }">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider pb-2 border-b">Keputusan Redaksi</h3>

                    <form action="{{ route('dashboard.review.article.submit', $article) }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Decision Radio Choices -->
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 p-2.5 rounded border border-slate-200 cursor-pointer hover:bg-slate-50" :class="decision === 'approve' ? 'border-emerald-500 bg-emerald-50/50' : ''">
                                <input type="radio" name="decision" value="approve" x-model="decision" class="text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <span class="text-xs font-bold text-emerald-800 block">Setujui & Terbitkan</span>
                                    <span class="text-[10px] text-slate-500">Naskah layak dan langsung tayang publik.</span>
                                </div>
                            </label>

                            <label class="flex items-center gap-2 p-2.5 rounded border border-slate-200 cursor-pointer hover:bg-slate-50" :class="decision === 'revision' ? 'border-amber-500 bg-amber-50/50' : ''">
                                <input type="radio" name="decision" value="revision" x-model="decision" class="text-amber-600 focus:ring-amber-500">
                                <div>
                                    <span class="text-xs font-bold text-amber-800 block">Minta Revisi Penulis</span>
                                    <span class="text-[10px] text-slate-500">Kembalikan naskah dengan catatan koreksi.</span>
                                </div>
                            </label>

                            <label class="flex items-center gap-2 p-2.5 rounded border border-slate-200 cursor-pointer hover:bg-slate-50" :class="decision === 'reject' ? 'border-rose-500 bg-rose-50/50' : ''">
                                <input type="radio" name="decision" value="reject" x-model="decision" class="text-rose-600 focus:ring-rose-500">
                                <div>
                                    <span class="text-xs font-bold text-rose-800 block">Tolak Kiriman</span>
                                    <span class="text-[10px] text-slate-500">Naskah tidak memenuhi kaidah publikasi.</span>
                                </div>
                            </label>
                        </div>

                        <!-- Catatan Editor / Alasan -->
                        <div>
                            <x-input-label for="note" value="Catatan Redaksi / Instruksi Revisi" />
                            <textarea id="note" name="note" rows="4" 
                                      class="mt-1 block w-full text-xs border-gray-300 rounded-md focus:border-purple-600 focus:ring-purple-600"
                                      placeholder="Tuliskan catatan perbaikan atau alasan bila meminta revisi / tolak..."></textarea>
                            <x-input-error :messages="$errors->get('note')" class="mt-1" />
                        </div>

                        <!-- Scheduled Publish (Only for approve) -->
                        <div x-show="decision === 'approve'">
                            <x-input-label for="published_at" value="Jadwalkan Waktu Terbit (Opsional)" />
                            <input type="datetime-local" id="published_at" name="published_at" 
                                   class="mt-1 block w-full text-xs border-gray-300 rounded-md focus:border-purple-600 focus:ring-purple-600">
                            <p class="text-[10px] text-slate-400 mt-0.5">Biarkan kosong untuk langsung tayang sekarang.</p>
                        </div>

                        <button type="submit" 
                                class="w-full py-2.5 px-4 text-xs font-bold text-white rounded-md shadow transition"
                                :class="{
                                    'bg-emerald-700 hover:bg-emerald-800': decision === 'approve',
                                    'bg-amber-600 hover:bg-amber-700': decision === 'revision',
                                    'bg-rose-700 hover:bg-rose-800': decision === 'reject'
                                }">
                            Kirim Keputusan Redaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>

