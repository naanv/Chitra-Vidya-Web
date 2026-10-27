<x-dashboard-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Bidang OSIS & Divisi Jurnalistik</h1>
            <p class="text-sm text-slate-500">Kelola penamaan bidang OSIS (1–9) dan divisi jurnalistik (1–3) secara fleksibel tanpa hardcode.</p>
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

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- OSIS Units (Bidang 1–9) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 bg-blue-50/70 border-b border-blue-200 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-blue-950 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        Bidang OSIS TJ STAR (1–9)
                    </h2>
                </div>
                <div class="divide-y divide-slate-200 p-2">
                    @forelse($osisUnits as $unit)
                        <form action="{{ route('dashboard.units.update', $unit) }}" method="POST" class="p-3 flex items-center gap-3 hover:bg-slate-50 rounded-lg">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="group" value="osis">
                            <div class="w-16">
                                <span class="text-xs font-bold text-slate-500">No.</span>
                                <input type="number" name="number" value="{{ $unit->number }}" required
                                       class="w-full text-xs font-bold border-slate-200 rounded-md py-1 px-2 text-center">
                            </div>
                            <div class="flex-1">
                                <span class="text-xs font-semibold text-slate-700">Nama Bidang</span>
                                <input type="text" name="name" value="{{ $unit->name }}" required
                                       class="w-full text-xs border-slate-200 rounded-md py-1 px-2">
                            </div>
                            <div class="pt-4">
                                <button type="submit" class="px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs rounded-md shadow-2xs">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">
                            Belum ada bidang OSIS terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Jurnalistik Units (Divisi 1–3) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 bg-purple-50/70 border-b border-purple-200 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-purple-950 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-600"></span>
                        Divisi Jurnalistik Chitra Vidya (1–3)
                    </h2>
                </div>
                <div class="divide-y divide-slate-200 p-2">
                    @forelse($jurnalistikUnits as $unit)
                        <form action="{{ route('dashboard.units.update', $unit) }}" method="POST" class="p-3 flex items-center gap-3 hover:bg-slate-50 rounded-lg">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="group" value="jurnalistik">
                            <div class="w-16">
                                <span class="text-xs font-bold text-slate-500">No.</span>
                                <input type="number" name="number" value="{{ $unit->number }}" required
                                       class="w-full text-xs font-bold border-slate-200 rounded-md py-1 px-2 text-center">
                            </div>
                            <div class="flex-1">
                                <span class="text-xs font-semibold text-slate-700">Nama Divisi</span>
                                <input type="text" name="name" value="{{ $unit->name }}" required
                                       class="w-full text-xs border-slate-200 rounded-md py-1 px-2">
                            </div>
                            <div class="pt-4">
                                <button type="submit" class="px-3 py-1.5 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-md shadow-2xs">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">
                            Belum ada divisi jurnalistik terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>

