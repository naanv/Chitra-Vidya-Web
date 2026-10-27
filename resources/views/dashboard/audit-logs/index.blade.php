<x-dashboard-layout>
    <x-slot name="header">
        Catatan Audit Log Sistem
    </x-slot>

    <div class="space-y-6">
        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('dashboard.audit-logs.index') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari IP, aksi, nama..." class="text-xs rounded-md border-slate-300 w-60">
                </div>

                <div>
                    <input type="text" name="action" value="{{ request('action') }}" placeholder="Filter aksi (mis. auth., article.)..." class="text-xs rounded-md border-slate-300 w-52">
                </div>

                <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-md">
                    Cari Log
                </button>
            </form>

            <span class="text-xs text-slate-500">
                Total: {{ $logs->total() }} catatan audit
            </span>
        </div>

        <!-- Audit Log Table -->
        <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 text-slate-700 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Waktu (WITA)</th>
                            <th class="px-4 py-3">Aktor / Pengguna</th>
                            <th class="px-4 py-3">Aksi</th>
                            <th class="px-4 py-3">Target</th>
                            <th class="px-4 py-3">Alamat IP & Agen</th>
                            <th class="px-4 py-3 text-right">Properti Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($logs as $log)
                            <tr class="hover:bg-slate-50/80 transition" x-data="{ openDetail: false }">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600 font-mono text-[11px]">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($log->user)
                                        <div class="font-bold text-slate-900">{{ $log->user->name }}</div>
                                        <div class="text-[10px] text-slate-500">{{ $log->user->email }}</div>
                                    @else
                                        <span class="italic text-slate-400">Sistem / Anonim</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-purple-100 text-purple-900">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    @if($log->target_type)
                                        <span class="font-semibold text-slate-800">{{ class_basename($log->target_type) }}</span>
                                        <span class="text-slate-500 font-mono text-[10px]">#{{ $log->target_id }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-[11px] text-slate-600">
                                    <div class="font-mono">{{ $log->ip }}</div>
                                    <div class="text-[10px] text-slate-400 truncate max-w-xs">{{ $log->user_agent }}</div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if(!empty($log->properties))
                                        <button type="button" @click="openDetail = !openDetail" class="text-purple-700 hover:text-purple-900 font-semibold underline text-[11px]">
                                            <span x-show="!openDetail">Lihat JSON</span>
                                            <span x-show="openDetail" x-cloak>Tutup JSON</span>
                                        </button>
                                        <div x-show="openDetail" x-cloak class="mt-2 text-left bg-slate-900 text-emerald-400 p-2 rounded text-[10px] font-mono overflow-x-auto max-w-md ml-auto">
                                            <pre>{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                        </div>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                    Tidak ada catatan audit log yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>

