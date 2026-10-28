<x-dashboard-layout>
    <div class="space-y-6">
        <!-- Header & Action -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Manajemen Majalah Digital</h1>
                <p class="text-sm text-slate-500">Kelola publikasi majalah sekolah, edisi berkala, dan berkas flipbook digital.</p>
            </div>
            <div>
                <a href="{{ route('dashboard.magazines.create') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Unggah Majalah Baru
                </a>
            </div>
        </div>

        @if(session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        <!-- Filter & Search Toolbar -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <form method="GET" action="{{ route('dashboard.magazines.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau edisi..." 
                           class="w-full text-sm border-slate-300 rounded-lg focus:ring-purple-600 focus:border-purple-600">
                </div>
                <div>
                    <select name="status" class="w-full text-sm border-slate-300 rounded-lg focus:ring-purple-600 focus:border-purple-600">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Review</option>
                        <option value="revision_requested" {{ request('status') === 'revision_requested' ? 'selected' : '' }}>Revisi Diminta</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Terbit</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div>
                    <select name="publisher" class="w-full text-sm border-slate-300 rounded-lg focus:ring-purple-600 focus:border-purple-600">
                        <option value="">Semua Penerbit</option>
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->slug }}" {{ request('publisher') === $pub->slug ? 'selected' : '' }}>{{ $pub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['q', 'status', 'publisher']))
                        <a href="{{ route('dashboard.magazines.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Magazines Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-bold text-slate-500 tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Majalah & Edisi</th>
                            <th class="px-5 py-3">Penerbit</th>
                            <th class="px-5 py-3">Halaman & PDF</th>
                            <th class="px-5 py-3">Konversi</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($magazines as $magazine)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($magazine->cover_image)
                                            <img src="{{ asset('storage/' . $magazine->cover_image) }}" alt="" class="w-10 h-14 object-cover rounded shadow-xs bg-slate-100 shrink-0">
                                        @else
                                            <div class="w-10 h-14 bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xs rounded shrink-0">
                                                PDF
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-semibold text-slate-900">
                                                {{ $magazine->title }}
                                            </div>
                                            <div class="text-xs text-slate-500 flex items-center gap-2 mt-0.5">
                                                <span class="font-medium text-purple-700">{{ $magazine->edition ?? 'Tanpa edisi' }}</span>
                                                <span>•</span>
                                                <span>{{ $magazine->user->name }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold {{ $magazine->publisher?->isOsis() ? 'bg-sky-100 text-sky-800' : ($magazine->publisher?->isChitraVidya() ? 'bg-purple-100 text-purple-800' : 'bg-slate-100 text-slate-800') }}">
                                        {{ $magazine->publisher?->name ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-500">
                                    <div>{{ $magazine->page_count ?? '-' }} Halaman</div>
                                    <div class="text-[11px] text-slate-400">
                                        {{ $magazine->pdf_size ? number_format($magazine->pdf_size / 1048576, 1) . ' MB' : '-' }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @php
                                        $convStatus = $magazine->conversion_status?->value ?? 'queued';
                                        $convStyles = [
                                            'queued' => 'bg-amber-100 text-amber-800',
                                            'processing' => 'bg-blue-100 text-blue-800 animate-pulse',
                                            'done' => 'bg-emerald-100 text-emerald-800',
                                            'failed' => 'bg-rose-100 text-rose-800',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold {{ $convStyles[$convStatus] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ ucfirst($convStatus) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @php
                                        $statusStyles = [
                                            'draft' => 'bg-slate-100 text-slate-700',
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'published' => 'bg-emerald-100 text-emerald-800',
                                            'revision_requested' => 'bg-orange-100 text-orange-800',
                                            'rejected' => 'bg-rose-100 text-rose-800',
                                            'archived' => 'bg-slate-200 text-slate-600',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusStyles[$magazine->status->value] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $magazine->status->label() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="inline-flex items-center gap-2">
                                        @if($magazine->status->value === 'published')
                                            <a href="{{ route('magazines.show', $magazine->slug) }}" target="_blank" class="text-purple-600 hover:text-purple-900 font-medium">
                                                Lihat
                                            </a>
                                        @endif

                                        @can('update', $magazine)
                                            <a href="{{ route('dashboard.magazines.edit', $magazine) }}" class="text-slate-600 hover:text-slate-900 font-medium">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('retract', $magazine)
                                            <form action="{{ route('dashboard.magazines.retract', $magazine) }}" method="POST" onsubmit="return confirm('Tarik kembali kiriman majalah ini ke status draf?')">
                                                @csrf
                                                <button type="submit" class="text-amber-600 hover:text-amber-900 font-medium">
                                                    Tarik
                                                </button>
                                            </form>
                                        @endcan

                                        @can('delete', $magazine)
                                            <form action="{{ route('dashboard.magazines.destroy', $magazine) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus majalah ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                                    Belum ada majalah digital yang diunggah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($magazines->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $magazines->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
