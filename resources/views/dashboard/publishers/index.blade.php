<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Manajemen Penerbit & Penugasan Editor') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('status'))
                <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 font-medium text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 font-medium text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Daftar Penerbit</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Kelola lembaga penerbit resmi dan tugaskan editor yang berwenang meninjau konten.</p>
                    </div>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach($publishers as $pub)
                        <div class="p-6 space-y-4" x-data="{ editing: false }">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center font-bold text-lg {{ $pub->isOsis() ? 'bg-sky-100 text-sky-800' : ($pub->isChitraVidya() ? 'bg-purple-100 text-purple-900' : 'bg-slate-100 text-slate-700') }}">
                                        @if($pub->logo)
                                            <img src="{{ asset($pub->logo) }}" alt="{{ $pub->name }}" class="w-10 h-10 object-contain rounded">
                                        @else
                                            {{ substr($pub->name, 0, 2) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="text-base font-bold text-slate-900">{{ $pub->name }}</h4>
                                            <span class="text-xs px-2 py-0.5 rounded font-mono font-bold bg-slate-100 text-slate-600">/penerbit/{{ $pub->slug }}</span>
                                            @if($pub->is_active)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-rose-100 text-rose-800">Nonaktif</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1">{{ $pub->description ?? 'Tidak ada deskripsi.' }}</p>
                                        
                                        <div class="flex items-center gap-4 mt-3 text-xs text-slate-600">
                                            <span><strong>{{ $pub->articles->count() }}</strong> Berita</span>
                                            <span>•</span>
                                            <span><strong>{{ $pub->magazines->count() }}</strong> Majalah</span>
                                            <span>•</span>
                                            <span><strong>{{ $pub->editors->count() }}</strong> Editor Ditugaskan</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <a href="{{ route('publishers.show', $pub->slug) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 inline-flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        Lihat Halaman Publik
                                    </a>
                                    <button type="button" @click="editing = !editing" class="px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 text-xs font-bold hover:bg-purple-100">
                                        <span x-show="!editing">Tugaskan Editor</span>
                                        <span x-show="editing">Tutup Form</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Assigned Editors Badges -->
                            <div class="mt-2">
                                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1.5">Editor Penanggung Jawab:</span>
                                <div class="flex flex-wrap gap-2 items-center">
                                    @forelse($pub->editors as $editor)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-900 border border-purple-200">
                                            <svg class="w-3.5 h-3.5 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                                            {{ $editor->name }} ({{ $editor->email }})
                                        </span>
                                    @empty
                                        <span class="text-xs text-amber-700 bg-amber-50 px-2.5 py-1 rounded border border-amber-200 italic">
                                            Belum ada editor ditugaskan. Kiriman baru ke penerbit ini akan masuk antrean review Admin.
                                        </span>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Assignment Form (Toggle) -->
                            <div x-show="editing" x-cloak class="mt-4 pt-4 border-t border-slate-100 bg-slate-50 p-4 rounded-xl">
                                <form method="POST" action="{{ route('dashboard.publishers.update', $pub) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Editor Penanggung Jawab:</label>
                                            @if($editors->isEmpty())
                                                <p class="text-xs text-slate-500 italic">Belum ada akun dengan peran Editor aktif di sistem. Buat atau ubah peran pengguna menjadi Editor terlebih dahulu.</p>
                                            @else
                                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                                                    @foreach($editors as $ed)
                                                        <label class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer hover:bg-purple-50/50">
                                                            <input type="checkbox" name="editor_ids[]" value="{{ $ed->id }}" 
                                                                {{ $pub->editors->contains($ed->id) ? 'checked' : '' }}
                                                                class="rounded text-purple-600 focus:ring-purple-500">
                                                            <span class="text-xs font-medium text-slate-800">{{ $ed->name }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat:</label>
                                            <textarea name="description" rows="2" class="w-full text-xs rounded-lg border-slate-300 focus:border-purple-500 focus:ring-purple-500">{{ old('description', $pub->description) }}</textarea>
                                        </div>

                                        <div class="flex items-center justify-end gap-2 pt-2">
                                            <button type="button" @click="editing = false" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-purple-700 text-white text-xs font-bold hover:bg-purple-800">Simpan Perubahan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
