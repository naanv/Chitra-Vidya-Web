<x-dashboard-layout>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kelola Tentang & Anggota Organisasi</h1>
                <p class="text-sm text-slate-500">Kelola profil guru, pengurus OSIS, tim redaksi jurnalistik, dan pendiri sekolah.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard.members.create', ['group' => $selectedGroup, 'period_id' => $selectedPeriodId]) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Anggota
                </a>
            </div>
        </div>

        @if(session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        <!-- Group Navigation Tabs -->
        <div class="border-b border-slate-200">
            <nav class="flex space-x-6">
                @php
                    $groups = [
                        'guru' => 'Dewan Guru',
                        'osis' => 'Pengurus OSIS',
                        'jurnalistik' => 'Jurnalistik Chitra Vidya',
                        'founder' => 'Founder Jurnalistik (6 Orang)',
                    ];
                @endphp
                @foreach($groups as $grpKey => $grpLabel)
                    <a href="{{ route('dashboard.members.index', ['group' => $grpKey]) }}"
                       class="py-3 px-1 border-b-2 text-sm font-bold transition flex items-center gap-2 {{ $selectedGroup === $grpKey ? 'border-purple-700 text-purple-700' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                        <span>{{ $grpLabel }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('dashboard.members.index') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <input type="hidden" name="group" value="{{ $selectedGroup }}">

                @if(in_array($selectedGroup, ['osis', 'jurnalistik']))
                    <div>
                        <select name="period_id" onchange="this.form.submit()"
                                class="text-sm border-slate-300 rounded-lg focus:ring-purple-600 focus:border-purple-600">
                            @foreach($periods as $period)
                                <option value="{{ $period->id }}" {{ (string) $selectedPeriodId === (string) $period->id ? 'selected' : '' }}>
                                    Periode {{ $period->name }} {{ $period->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau jabatan..."
                           class="text-sm border-slate-300 rounded-lg focus:ring-purple-600 focus:border-purple-600 w-52 sm:w-64">
                </div>

                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg transition">
                    Cari
                </button>

                @if(request()->hasAny(['q', 'period_id']))
                    <a href="{{ route('dashboard.members.index', ['group' => $selectedGroup]) }}" class="text-xs text-slate-500 hover:text-purple-700 py-2">
                        Reset
                    </a>
                @endif
            </form>

            @if(in_array($selectedGroup, ['osis', 'jurnalistik']))
                <a href="{{ route('dashboard.periods.index') }}" class="text-xs font-semibold text-purple-700 hover:text-purple-900 flex items-center gap-1.5 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Salin Anggota Antar Periode
                </a>
            @endif
        </div>

        <!-- Members Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-bold text-slate-500 tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Nama & Panggilan</th>
                            <th class="px-5 py-3">Jabatan / Mapel</th>
                            @if(in_array($selectedGroup, ['osis', 'jurnalistik']))
                                <th class="px-5 py-3">Bidang / Divisi</th>
                                <th class="px-5 py-3">Periode</th>
                            @endif
                            @if($selectedGroup === 'founder')
                                <th class="px-5 py-3">Angkatan</th>
                            @endif
                            <th class="px-5 py-3">Urutan</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($members as $member)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if($member->photo)
                                            <img src="{{ asset('storage/' . $member->photo) }}" alt="" class="w-9 h-11 object-cover rounded-md bg-slate-100 shrink-0">
                                        @else
                                            <div class="w-9 h-11 rounded-md bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xs shrink-0">
                                                {{ mb_substr($member->nickname, 0, 2) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-bold text-slate-900">{{ $member->full_name }}</div>
                                            <div class="text-xs text-purple-700 font-medium">"{{ $member->nickname }}"</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs font-medium text-slate-800">
                                    {{ $member->subject_or_position ?: $member->role_title }}
                                </td>
                                @if(in_array($selectedGroup, ['osis', 'jurnalistik']))
                                    <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-500">
                                        {{ $member->unit ? $member->unit->name : '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-500">
                                        {{ $member->period?->name ?? '-' }}
                                    </td>
                                @endif
                                @if($selectedGroup === 'founder')
                                    <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-500">
                                        {{ $member->founder_batch ?? '-' }}
                                    </td>
                                @endif
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs font-mono text-slate-400">
                                    {{ $member->sort_order }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $member->is_visible ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $member->is_visible ? 'Tampil' : 'Disembunyikan' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-right text-xs">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('dashboard.members.edit', $member) }}" class="text-slate-600 hover:text-slate-900 font-medium">
                                            Edit
                                        </a>
                                        <form action="{{ route('dashboard.members.destroy', $member) }}" method="POST" onsubmit="return confirm('Hapus data anggota ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                    Belum ada data anggota di kelompok ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($members->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $members->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>

