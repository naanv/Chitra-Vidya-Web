<x-dashboard-layout>
    <x-slot name="header">
        Manajemen Pengguna & Hak Akses
    </x-slot>

    <div class="space-y-6">
        @if(session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-lg flex items-center justify-between">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('dashboard.users.index') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="text-xs rounded-md border-slate-300 w-52">
                </div>

                <div>
                    <select name="role" class="text-xs rounded-md border-slate-300">
                        <option value="">Semua Peran</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->value }}" {{ request('role') === $role->value ? 'selected' : '' }}>
                                {{ $role->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="status" class="text-xs rounded-md border-slate-300">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-md">
                    Filter
                </button>
            </form>

            <span class="text-xs text-slate-500">
                Total: {{ $users->total() }} pengguna terdaftar
            </span>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 text-slate-700 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Tipe & Kelas/Mapel</th>
                            <th class="px-4 py-3">Peran Saat Ini</th>
                            <th class="px-4 py-3 text-center">2FA TOTP</th>
                            <th class="px-4 py-3 text-center">Status Akun</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-900">{{ $user->name }}</div>
                                    <div class="text-slate-500 text-[11px]">{{ $user->email }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-medium text-slate-800 block">{{ $user->tipe_akun->label() }}</span>
                                    <span class="text-slate-500 text-[11px]">{{ $user->kelas_atau_mapel ?: '-' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('dashboard.users.update-role', $user) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="text-xs rounded border-slate-300 py-1 font-semibold {{ $user->role === \App\Enums\UserRole::Admin ? 'text-rose-700 bg-rose-50' : ($user->role === \App\Enums\UserRole::Editor ? 'text-purple-700 bg-purple-50' : 'text-slate-700') }}">
                                            @foreach($roles as $roleOption)
                                                <option value="{{ $roleOption->value }}" {{ $user->role === $roleOption ? 'selected' : '' }}>
                                                    {{ $roleOption->label() }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($user->hasEnabledTwoFactor())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600">
                                            Belum
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($user->is_active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('dashboard.users.toggle-active', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status aktif akun ini?');">
                                        @csrf
                                        @if($user->is_active)
                                            <button type="submit" class="px-2.5 py-1 text-[11px] font-semibold text-rose-700 hover:text-rose-900 hover:bg-rose-50 rounded border border-rose-200 transition">
                                                Nonaktifkan
                                            </button>
                                        @else
                                            <button type="submit" class="px-2.5 py-1 text-[11px] font-semibold text-emerald-700 hover:text-emerald-900 hover:bg-emerald-50 rounded border border-emerald-200 transition">
                                                Aktifkan
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                    Tidak ada data pengguna yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="p-4 border-t border-slate-200">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>

