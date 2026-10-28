<x-dashboard-layout>
    <x-slot name="header">
        Tambah Pengguna Baru
    </x-slot>

    <div class="space-y-6 max-w-4xl" x-data="{ tipeAkun: '{{ old('tipe_akun', 'siswa') }}', showPassword: false }">
        <div>
            <a href="{{ route('dashboard.users.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-purple-700 hover:text-purple-900 mb-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Manajemen Pengguna
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Buat Akun Pengguna Baru</h1>
            <p class="text-xs text-slate-500 mt-1">Buat akun untuk siswa, guru, jurnalis sekolah, editor, atau administrator baru.</p>
        </div>

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-lg">
                <div class="font-semibold text-rose-800 text-xs mb-1">Terdapat kesalahan pada formulir:</div>
                <ul class="list-disc list-inside text-xs text-rose-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dashboard.users.store') }}" method="POST" class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-sm space-y-6">
            @csrf

            <!-- Section 1: Data Identitas Pengguna -->
            <div class="space-y-4">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Informasi Pengguna
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               placeholder="Contoh: Ni Luh Putu Anggreni"
                               class="mt-1 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-xs">
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               placeholder="anggreni@chitravidya.sch.id"
                               class="mt-1 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-xs">
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Tipe Akun -->
                    <div>
                        <label for="tipe_akun" class="block text-xs font-bold text-slate-700">
                            Tipe Akun <span class="text-rose-500">*</span>
                        </label>
                        <select name="tipe_akun" id="tipe_akun" x-model="tipeAkun"
                                class="mt-1 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-xs font-medium">
                            @foreach($accountTypes as $type)
                                <option value="{{ $type->value }}" {{ old('tipe_akun') === $type->value ? 'selected' : '' }}>
                                    {{ $type->label() }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('tipe_akun')" class="mt-1" />
                    </div>

                    <!-- Kelas / Mata Pelajaran -->
                    <div>
                        <label for="kelas_atau_mapel" class="block text-xs font-bold text-slate-700">
                            <span x-text="tipeAkun === 'guru' ? 'Mata Pelajaran / Tugas Tambahan' : 'Kelas Siswa'"></span>
                        </label>
                        <input type="text" name="kelas_atau_mapel" id="kelas_atau_mapel" value="{{ old('kelas_atau_mapel') }}"
                               :placeholder="tipeAkun === 'guru' ? 'Contoh: Bahasa Bali / Pembina OSIS' : 'Contoh: XI Kuliner 2'"
                               class="mt-1 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-xs">
                        <x-input-error :messages="$errors->get('kelas_atau_mapel')" class="mt-1" />
                    </div>
                </div>
            </div>

            <!-- Section 2: Peran & Otorisasi Sistem -->
            <div class="space-y-4 pt-2">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Peran & Hak Akses
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Peran / Role -->
                    <div>
                        <label for="role" class="block text-xs font-bold text-slate-700">
                            Peran Pengguna (Role) <span class="text-rose-500">*</span>
                        </label>
                        <select name="role" id="role"
                                class="mt-1 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-xs font-semibold">
                            @foreach($roles as $roleOption)
                                <option value="{{ $roleOption->value }}" {{ old('role', 'kontributor') === $roleOption->value ? 'selected' : '' }}>
                                    {{ $roleOption->label() }}
                                    @if($roleOption === \App\Enums\UserRole::Admin)
                                        (Akses Penuh Administrator)
                                    @elseif($roleOption === \App\Enums\UserRole::Editor)
                                        (Moderasi & Review Konten)
                                    @else
                                        (Membuat & Mengirimkan Draf)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-1" />
                    </div>

                    <!-- Status Akun -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700">
                            Status Awal Akun
                        </label>
                        <div class="mt-2.5 flex items-center gap-3">
                            <label class="inline-flex items-center gap-2 cursor-pointer text-xs text-slate-700">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                                       class="rounded border-slate-300 text-purple-600 shadow-xs focus:ring-purple-500">
                                <span class="font-medium">Akun Langsung Aktif</span>
                            </label>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Jika dicentang, pengguna dapat langsung masuk ke dashboard.</p>
                        <x-input-error :messages="$errors->get('is_active')" class="mt-1" />
                    </div>
                </div>
            </div>

            <!-- Section 3: Keamanan & Kata Sandi -->
            <div class="space-y-4 pt-2">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Kata Sandi Awal
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Kata Sandi -->
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700">
                            Kata Sandi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative mt-1">
                            <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required
                                   placeholder="Minimal 8 karakter"
                                   class="block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-xs pr-10">
                            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <!-- Konfirmasi Kata Sandi -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-700">
                            Ulangi Kata Sandi <span class="text-rose-500">*</span>
                        </label>
                        <input :type="showPassword ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required
                               placeholder="Ketik ulang kata sandi di atas"
                               class="mt-1 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-xs">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('dashboard.users.index') }}" 
                   class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2 text-xs font-bold text-white bg-purple-700 hover:bg-purple-800 rounded-lg shadow-sm transition inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Buat Akun Pengguna
                </button>
            </div>
        </form>
    </div>
</x-dashboard-layout>

