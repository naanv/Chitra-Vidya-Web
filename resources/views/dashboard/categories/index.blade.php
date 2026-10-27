<x-dashboard-layout>
    <x-slot name="header">
        Kelola Kategori Berita & Majalah
    </x-slot>

    <div class="space-y-6 max-w-6xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Taksonomi Kategori</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kategori dipakai bersama oleh berita dan majalah, dibedakan kolom tipe.</p>
            </div>

            <!-- Tab Switcher Type: Berita / Majalah -->
            <div class="flex items-center gap-2 bg-slate-200 p-1 rounded-md">
                <a href="{{ route('dashboard.categories.index', ['type' => 'berita']) }}" 
                   class="px-3 py-1.5 rounded text-xs font-bold transition {{ $type === 'berita' ? 'bg-white text-purple-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Kategori Berita
                </a>
                <a href="{{ route('dashboard.categories.index', ['type' => 'majalah']) }}" 
                   class="px-3 py-1.5 rounded text-xs font-bold transition {{ $type === 'majalah' ? 'bg-white text-purple-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Kategori Majalah
                </a>
            </div>
        </div>

        @if(session('status'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Tambah Kategori (1 Col) -->
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b">
                    Tambah Kategori {{ ucfirst($type) }}
                </h3>

                <form action="{{ route('dashboard.categories.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="type" value="{{ $type }}">

                    <div>
                        <x-input-label for="name" value="Nama Kategori *" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full text-xs" :value="old('name')" required placeholder="Contoh: Prestasi Siswa" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="sort_order" value="Nomor Urutan (Sort Order)" />
                        <x-text-input id="sort_order" name="sort_order" type="number" class="mt-1 block w-full text-xs" :value="old('sort_order', 0)" min="0" />
                        <p class="text-[10px] text-slate-400 mt-0.5">Semakin kecil, tampil lebih awal di menu filter.</p>
                        <x-input-error :messages="$errors->get('sort_order')" class="mt-1" />
                    </div>

                    <button type="submit" class="w-full py-2 px-4 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-md shadow transition">
                        Simpan Kategori Baru
                    </button>
                </form>
            </div>

            <!-- Tabel Daftar Kategori (2 Cols) -->
            <div class="lg:col-span-2 bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-slate-50 border-b border-slate-200">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                        Daftar Kategori {{ ucfirst($type) }} Aktif
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 uppercase font-bold tracking-wider border-b">
                                <th class="py-2.5 px-4">Urutan</th>
                                <th class="py-2.5 px-4">Nama & Slug</th>
                                <th class="py-2.5 px-4">Jumlah Konten</th>
                                <th class="py-2.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($categories as $category)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-4 font-bold text-slate-500 w-16">
                                        #{{ $category->sort_order }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">{{ $category->name }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $category->slug }}</div>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700">
                                            {{ $type === 'berita' ? $category->articles_count : $category->magazines_count }} konten
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <form action="{{ route('dashboard.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini? Konten yang memakai kategori ini akan menjadi tanpa kategori.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold text-xs">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400">
                                        Belum ada kategori untuk tipe {{ $type }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>

