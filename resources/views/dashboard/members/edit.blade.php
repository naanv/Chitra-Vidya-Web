<x-dashboard-layout>
    <div class="space-y-6" x-data="{ selectedGroup: '{{ old('group', $member->group->value) }}' }">
        <div>
            <a href="{{ route('dashboard.members.index', ['group' => $member->group->value, 'period_id' => $member->period_id]) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-purple-700 hover:text-purple-900 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Anggota
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Anggota: {{ $member->full_name }}</h1>
            <p class="text-sm text-slate-500">Perbarui profil dan data keanggotaan dalam organisasi.</p>
        </div>

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-lg">
                <ul class="list-disc list-inside text-xs text-rose-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dashboard.members.update', $member) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-xs space-y-6">
            @csrf
            @method('PUT')

            <!-- Group Selector -->
            <div>
                <label for="group" class="block text-sm font-semibold text-slate-800">
                    Kelompok Anggota <span class="text-rose-500">*</span>
                </label>
                <select name="group" id="group" x-model="selectedGroup"
                        class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                    <option value="guru">Dewan Guru</option>
                    <option value="osis">Pengurus OSIS</option>
                    <option value="jurnalistik">Tim Jurnalistik Chitra Vidya</option>
                    <option value="founder">Founder Jurnalistik</option>
                </select>
            </div>

            <!-- Nickname & Full Name -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nickname" class="block text-sm font-semibold text-slate-800">
                        Nama Panggilan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nickname" id="nickname" value="{{ old('nickname', $member->nickname) }}" required
                           class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                </div>

                <div>
                    <label for="full_name" class="block text-sm font-semibold text-slate-800">
                        Nama Lengkap Beserta Gelar <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="full_name" id="full_name" value="{{ old('full_name', $member->full_name) }}" required
                           class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                </div>
            </div>

            <!-- Fields for Guru -->
            <div x-show="selectedGroup === 'guru'" class="space-y-4">
                <div>
                    <label for="subject_or_position" class="block text-sm font-semibold text-slate-800">
                        Mata Pelajaran / Jabatan Guru <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="subject_or_position" id="subject_or_position" value="{{ old('subject_or_position', $member->subject_or_position) }}"
                           placeholder="Contoh: Guru Produktif Perhotelan / Wakil Kepala Sekolah"
                           class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                </div>
            </div>

            <!-- Fields for OSIS & Jurnalistik -->
            <div x-show="selectedGroup === 'osis' || selectedGroup === 'jurnalistik'" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="period_id" class="block text-sm font-semibold text-slate-800">
                            Periode Kepengurusan <span class="text-rose-500">*</span>
                        </label>
                        <select name="period_id" id="period_id"
                                class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                            <option value="">-- Pilih Periode --</option>
                            @foreach($periods as $period)
                                <option value="{{ $period->id }}" {{ (string) old('period_id', $member->period_id) === (string) $period->id ? 'selected' : '' }}>
                                    Periode {{ $period->name }} {{ $period->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="unit_id" class="block text-sm font-semibold text-slate-800">
                            Bidang / Divisi
                        </label>
                        <select name="unit_id" id="unit_id"
                                class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                            <option value="">-- Tanpa Bidang (Inti Pengurus) --</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}" {{ (string) old('unit_id', $member->unit_id) === (string) $unit->id ? 'selected' : '' }}>
                                    {{ $unit->group->label() }}: {{ $unit->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="role_title" class="block text-sm font-semibold text-slate-800">
                        Jabatan dalam Organisasi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="role_title" id="role_title" value="{{ old('role_title', $member->role_title) }}"
                           placeholder="Contoh: Ketua OSIS / Pemimpin Redaksi"
                           class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                </div>
            </div>

            <!-- Fields for Founder -->
            <div x-show="selectedGroup === 'founder'" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="founder_role" class="block text-sm font-semibold text-slate-800">
                            Peran sebagai Founder <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="role_title" id="founder_role" value="{{ old('role_title', $member->role_title) }}"
                               placeholder="Contoh: Inisiator Ekstrakurikuler Jurnalistik"
                               class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                    </div>

                    <div>
                        <label for="founder_batch" class="block text-sm font-semibold text-slate-800">
                            Angkatan Kelulusan
                        </label>
                        <input type="text" name="founder_batch" id="founder_batch" value="{{ old('founder_batch', $member->founder_batch) }}"
                               placeholder="Contoh: Angkatan 2021"
                               class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                    </div>
                </div>
            </div>

            <!-- Photo & Sort Order -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t">
                <div class="sm:col-span-2 space-y-2">
                    <label for="photo" class="block text-sm font-semibold text-slate-800">
                        Foto Anggota (Potret 4:5)
                    </label>
                    @if($member->photo)
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('storage/' . $member->photo) }}" alt="" class="w-12 h-16 object-cover rounded-md border">
                            <span class="text-xs text-slate-500">Unggah foto baru untuk mengganti</span>
                        </div>
                    @endif
                    <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp"
                           class="mt-1.5 block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-100 file:text-purple-800 hover:file:bg-purple-200">
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-slate-800">
                        Urutan Tampil
                    </label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $member->sort_order) }}" min="0"
                           class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:ring-purple-600 focus:border-purple-600 text-sm">
                </div>
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_visible" value="1" {{ old('is_visible', $member->is_visible) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-purple-700 focus:ring-purple-600 h-4 w-4">
                    <span class="text-sm font-medium text-slate-700">Tampilkan anggota ini di halaman publik</span>
                </label>
            </div>

            <div class="pt-4 border-t flex justify-end gap-3">
                <a href="{{ route('dashboard.members.index', ['group' => $member->group->value, 'period_id' => $member->period_id]) }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-purple-700 hover:bg-purple-800 text-white text-sm font-bold shadow-sm transition">
                    Perbarui Anggota
                </button>
            </div>
        </form>
    </div>
</x-dashboard-layout>

