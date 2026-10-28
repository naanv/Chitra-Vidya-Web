<x-dashboard-layout>
    <x-slot name="header">
        Manajemen Pengguna & Hak Akses
    </x-slot>

    <div class="space-y-6">
        <!-- Page Header & Add User Action -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Manajemen Pengguna & Hak Akses</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola data pengguna, penetapan peran (Admin, Editor, Kontributor), aktivasi akun, dan pembuatan akun baru.</p>
            </div>
            @can('create', App\Models\User::class)
                <a href="{{ route('dashboard.users.create') }}" 
                   class="inline-flex items-center gap-2 px-3.5 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Tambah Pengguna Baru
                </a>
            @endcan
        </div>

        @if(session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium rounded-lg flex items-center justify-between">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium rounded-lg flex items-center justify-between">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-lg">
                <div class="font-bold text-rose-800 text-xs mb-1">Pemberitahuan:</div>
                <ul class="list-disc list-inside text-xs text-rose-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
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

                <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-md transition">
                    Filter
                </button>
            </form>

            <span class="text-xs text-slate-500">
                Total: <strong>{{ $users->total() }}</strong> pengguna terdaftar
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
                                    <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                        <span>{{ $user->name }}</span>
                                        @if(auth()->id() === $user->id)
                                            <span class="px-1.5 py-0.5 rounded text-[10px] bg-purple-100 text-purple-800 font-semibold">Anda</span>
                                        @endif
                                    </div>
                                    <div class="text-slate-500 text-[11px]">{{ $user->email }}</div>
                                    @if($user->articles_count > 0 || $user->magazines_count > 0)
                                        <div class="text-[10px] text-slate-400 mt-0.5">
                                            {{ $user->articles_count }} berita · {{ $user->magazines_count }} majalah
                                        </div>
                                    @endif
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
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Tombol Aktif / Nonaktifkan -->
                                        <form method="POST" action="{{ route('dashboard.users.toggle-active', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status aktif akun {{ $user->name }}?');">
                                            @csrf
                                            @if($user->is_active)
                                                <button type="submit" 
                                                        class="px-2 py-1 text-[11px] font-semibold text-slate-700 hover:text-rose-700 hover:bg-rose-50 rounded border border-slate-300 transition"
                                                        title="Nonaktifkan akun">
                                                    Nonaktifkan
                                                </button>
                                            @else
                                                <button type="submit" 
                                                        class="px-2 py-1 text-[11px] font-semibold text-emerald-700 hover:text-emerald-900 hover:bg-emerald-50 rounded border border-emerald-300 transition"
                                                        title="Aktifkan akun">
                                                    Aktifkan
                                                </button>
                                            @endif
                                        </form>

                                        <!-- Tombol Hapus Akun -->
                                        @if(auth()->id() !== $user->id)
                                            <form method="POST" action="{{ route('dashboard.users.destroy', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin MENGHAPUS PERMANEN akun \'{{ $user->name }}\'?\n\nPerhatian: Akun yang telah menulis artikel atau majalah tidak dapat dihapus (gunakan Nonaktifkan). Tindakan ini tidak dapat dibatalkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="px-2 py-1 text-[11px] font-semibold text-rose-700 hover:text-rose-900 hover:bg-rose-100/80 rounded border border-rose-300 transition inline-flex items-center gap-1"
                                                        title="Hapus akun permanen">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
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
