<x-dashboard-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Periode Kepengurusan Sekolah</h1>
            <p class="text-sm text-slate-500">Kelola tahun ajaran kepengurusan OSIS dan Ekstrakurikuler Jurnalistik Chitra Vidya.</p>
        </div>

        @if(session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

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
            <!-- Left: Periods List (2 cols) -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-4 bg-slate-50 border-b border-slate-200">
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Daftar Periode Tersedia</h2>
                    </div>
                    <div class="divide-y divide-slate-200">
                        @forelse($periods as $period)
                            <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-base font-bold text-slate-900">{{ $period->name }}</span>
                                        @if($period->is_active)
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                Aktif
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        {{ $period->members_count }} Anggota Terdaftar (OSIS & Jurnalistik)
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <form action="{{ route('dashboard.periods.update', $period) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $period->name }}">
                                        <input type="hidden" name="is_active" value="{{ $period->is_active ? '0' : '1' }}">
                                        <button type="submit" 
                                                class="px-3 py-1.5 rounded text-xs font-semibold {{ $period->is_active ? 'bg-slate-100 hover:bg-slate-200 text-slate-600' : 'bg-purple-100 hover:bg-purple-200 text-purple-800' }}">
                                            {{ $period->is_active ? 'Nonaktifkan' : 'Jadikan Aktif' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-slate-400 text-sm">
                                Belum ada periode kepengurusan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right: Action Forms (1 col) -->
            <div class="space-y-6">
                <!-- Add Period Form -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-sm font-bold text-slate-900">Tambah Periode Baru</h3>
                    <form action="{{ route('dashboard.periods.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-700">Nama Periode</label>
                            <input type="text" name="name" id="name" required placeholder="Contoh: 2026/2027"
                                   class="mt-1 block w-full rounded-lg border-slate-300 text-xs focus:ring-purple-600 focus:border-purple-600">
                        </div>
                        <div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-purple-700 focus:ring-purple-600 h-4 w-4">
                                <span class="text-xs font-medium text-slate-700">Langsung jadikan periode aktif</span>
                            </label>
                        </div>
                        <button type="submit" class="w-full py-2 px-4 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-lg transition">
                            Tambah Periode
                        </button>
                    </form>
                </div>

                <!-- Copy Members Form -->
                <div class="bg-purple-50/70 p-5 rounded-xl border border-purple-200 shadow-xs space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-purple-950 flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Salin Anggota Antar Periode
                        </h3>
                        <p class="text-[11px] text-purple-800 mt-1 leading-normal">
                            Salin struktur anggota OSIS dan Jurnalistik dari periode sebelumnya ke periode baru agar tidak perlu menginput ulang saat pergantian tahun ajaran.
                        </p>
                    </div>

                    <form action="{{ route('dashboard.periods.copy-members') }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label for="source_period_id" class="block text-xs font-semibold text-purple-950">Dari Periode (Asal)</label>
                            <select name="source_period_id" id="source_period_id" required
                                    class="mt-1 block w-full rounded-lg border-purple-200 text-xs focus:ring-purple-600 focus:border-purple-600">
                                <option value="">-- Pilih Periode Asal --</option>
                                @foreach($periods as $period)
                                    <option value="{{ $period->id }}">{{ $period->name }} ({{ $period->members_count }} Anggota)</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="target_period_id" class="block text-xs font-semibold text-purple-950">Ke Periode (Tujuan)</label>
                            <select name="target_period_id" id="target_period_id" required
                                    class="mt-1 block w-full rounded-lg border-purple-200 text-xs focus:ring-purple-600 focus:border-purple-600">
                                <option value="">-- Pilih Periode Tujuan --</option>
                                @foreach($periods as $period)
                                    <option value="{{ $period->id }}">{{ $period->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" 
                                onclick="return confirm('Salin seluruh anggota dari periode asal ke periode tujuan? Anggota yang sudah ada tidak akan diduplikasi.')"
                                class="w-full py-2.5 px-4 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-lg shadow-sm transition">
                            Proses Salin Anggota
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>

