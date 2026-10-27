<x-public-layout>
    <div class="py-12 bg-slate-50 min-h-screen"
         x-data="{
             activeModal: false,
             modalData: {
                 nickname: '',
                 fullName: '',
                 role: '',
                 extra: '',
                 photo: '',
                 group: ''
             },
             openModal(data) {
                 this.modalData = data;
                 this.activeModal = true;
                 this.$nextTick(() => {
                     $refs.closeButton?.focus();
                 });
             },
             closeModal() {
                 this.activeModal = false;
             }
         }"
         @keydown.escape.window="closeModal()">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

            <!-- 1. Header & Profil Sekolah (Three Logos) -->
            <section class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-8 sm:p-12 relative overflow-hidden">
                <div class="flex flex-wrap items-center justify-center gap-6 sm:gap-10 pb-8 border-b border-slate-100">
                    <img src="{{ asset('storage/brand/logo-sekolah.jpg') }}" alt="Logo SMK Pariwisata Triatma Jaya Badung" class="h-16 sm:h-20 w-auto object-contain">
                    <img src="{{ asset('storage/brand/logo-chitravidya.png') }}" alt="Logo Jurnalistik Chitra Vidya" class="h-16 sm:h-20 w-auto object-contain">
                    <img src="{{ asset('storage/brand/logo-osis.jpg') }}" alt="Logo OSIS TJ STAR" class="h-16 sm:h-20 w-auto object-contain">
                </div>

                <div class="mt-8 text-center max-w-3xl mx-auto space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-100 text-purple-800 text-xs font-bold uppercase tracking-wider">
                        Profil & Sejarah Lembaga
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        Tentang {{ $siteName }}
                    </h1>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        {{ $siteName }} adalah platform media berita dan majalah sekolah digital resmi yang diterbitkan secara kolaboratif oleh <strong>Ekstrakurikuler Jurnalistik Chitra Vidya</strong> dan <strong>OSIS TJ STAR</strong> di bawah naungan <strong>{{ $schoolName }}</strong>.
                    </p>
                </div>

                <!-- Visi & Misi Box -->
                <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-6 rounded-2xl bg-purple-50/70 border border-purple-100 space-y-2">
                        <h2 class="text-base font-bold text-purple-950 flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Visi Publikasi
                        </h2>
                        <p class="text-xs sm:text-sm text-purple-900 leading-relaxed">
                            Mewujudkan wadah literasi dan jurnalisme sekolah yang berintegritas, kreatif, mencerdaskan, dan mencerminkan keunggulan talenta siswa pariwisata di era digital.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Misi Redaksi
                        </h2>
                        <ul class="text-xs sm:text-sm text-slate-600 list-disc list-inside space-y-1">
                            <li>Menyajikan warta kegiatan sekolah yang akurat, berimbang, dan beretika.</li>
                            <li>Menerbitkan majalah digital berkala berstandar flipbook interaktif.</li>
                            <li>Mengembangkan potensi bakat penulisan, fotografi, dan kepemimpinan siswa.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Period Switcher Toolbar for OSIS & Jurnalistik -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-2 text-sm text-slate-700 font-semibold">
                    <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Periode Kepengurusan yang Ditampilkan:</span>
                    <strong class="text-purple-900">{{ $selectedPeriod?->name ?? 'Terbaru' }}</strong>
                    @if($selectedPeriod?->is_active)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                    @endif
                </div>

                <form method="GET" action="{{ route('about') }}" class="flex items-center gap-2">
                    <label for="period_select" class="text-xs text-slate-500 font-medium">Pilih Periode:</label>
                    <select id="period_select" name="period_id" onchange="this.form.submit()"
                            class="text-xs rounded-lg border-slate-200 bg-slate-50 py-1.5 pl-3 pr-8 font-semibold text-slate-800 focus:ring-purple-600 focus:border-purple-600">
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" {{ $selectedPeriod?->id === $p->id ? 'selected' : '' }}>
                                Periode {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <!-- 2. Ekstrakurikuler Jurnalistik Chitra Vidya -->
            <section class="space-y-6">
                <div class="flex items-center justify-between border-b pb-4">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-purple-700">Redaksi Situs & Majalah</div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Tim Jurnalistik Chitra Vidya</h2>
                    </div>
                    <span class="text-xs font-bold bg-purple-100 text-purple-800 px-3 py-1 rounded-full">
                        {{ $jurnalistikMembers->count() }} Anggota
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-6">
                    @forelse($jurnalistikMembers as $jurnalis)
                        <button type="button"
                                @click="openModal({
                                    nickname: '{{ addslashes($jurnalis->nickname) }}',
                                    fullName: '{{ addslashes($jurnalis->full_name) }}',
                                    role: '{{ addslashes($jurnalis->role_title) }}',
                                    extra: '{{ addslashes($jurnalis->unit ? $jurnalis->unit->name : 'Pengurus Inti Redaksi') }}',
                                    photo: '{{ $jurnalis->photo ? asset('storage/' . $jurnalis->photo) : '' }}',
                                    group: 'Tim Jurnalistik'
                                })"
                                class="bg-white p-3 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-md hover:border-purple-400 transition text-center flex flex-col items-center group cursor-pointer">
                            <div class="aspect-4/5 w-full rounded-xl overflow-hidden bg-slate-100 mb-2 relative">
                                @if($jurnalis->photo)
                                    <img src="{{ asset('storage/' . $jurnalis->photo) }}" alt="Foto {{ $jurnalis->nickname }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-purple-100 text-purple-800 font-bold text-lg">
                                        {{ mb_substr($jurnalis->nickname, 0, 2) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="text-xs font-bold text-slate-900 group-hover:text-purple-700 transition line-clamp-1">{{ $jurnalis->nickname }}</h3>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $jurnalis->role_title }}</p>
                        </button>
                    @empty
                        <div class="col-span-full py-8 text-center text-xs text-slate-400 bg-white rounded-xl border border-slate-200">
                            Belum ada data anggota jurnalistik untuk periode {{ $selectedPeriod?->name ?? 'ini' }}.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- 3. OSIS TJ STAR -->
            <section class="space-y-6">
                <div class="flex items-center justify-between border-b pb-4">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-blue-700">Organisasi Siswa Intra Sekolah</div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Pengurus OSIS TJ STAR</h2>
                    </div>
                    <span class="text-xs font-bold bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                        {{ $osisMembers->count() }} Pengurus
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-6">
                    @forelse($osisMembers as $osis)
                        <button type="button"
                                @click="openModal({
                                    nickname: '{{ addslashes($osis->nickname) }}',
                                    fullName: '{{ addslashes($osis->full_name) }}',
                                    role: '{{ addslashes($osis->role_title) }}',
                                    extra: '{{ addslashes($osis->unit ? $osis->unit->name : 'Pengurus Inti OSIS') }}',
                                    photo: '{{ $osis->photo ? asset('storage/' . $osis->photo) : '' }}',
                                    group: 'OSIS TJ STAR'
                                })"
                                class="bg-white p-3 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-md hover:border-blue-400 transition text-center flex flex-col items-center group cursor-pointer">
                            <div class="aspect-4/5 w-full rounded-xl overflow-hidden bg-slate-100 mb-2 relative">
                                @if($osis->photo)
                                    <img src="{{ asset('storage/' . $osis->photo) }}" alt="Foto {{ $osis->nickname }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-800 font-bold text-lg">
                                        {{ mb_substr($osis->nickname, 0, 2) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="text-xs font-bold text-slate-900 group-hover:text-blue-700 transition line-clamp-1">{{ $osis->nickname }}</h3>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $osis->role_title }}</p>
                        </button>
                    @empty
                        <div class="col-span-full py-8 text-center text-xs text-slate-400 bg-white rounded-xl border border-slate-200">
                            Belum ada data pengurus OSIS untuk periode {{ $selectedPeriod?->name ?? 'ini' }}.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- 4. Dewan Guru & Pengajar -->
            <section class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b pb-4">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-purple-700">Pendidik & Tenaga Kependidikan</div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Dewan Guru</h2>
                    </div>

                    <!-- Filter & Search for Guru -->
                    <form method="GET" action="{{ route('about') }}" class="flex flex-wrap items-center gap-2">
                        @if(request('period_id'))
                            <input type="hidden" name="period_id" value="{{ request('period_id') }}">
                        @endif

                        <select name="guru_mapel" onchange="this.form.submit()"
                                class="text-xs rounded-lg border-slate-200 bg-white py-1.5 pl-3 pr-8 font-medium text-slate-700 focus:ring-purple-600 focus:border-purple-600">
                            <option value="">Semua Mapel</option>
                            @foreach($subjects as $subj)
                                <option value="{{ $subj }}" {{ request('guru_mapel') === $subj ? 'selected' : '' }}>{{ $subj }}</option>
                            @endforeach
                        </select>

                        <div class="relative">
                            <input type="text" name="guru_q" value="{{ request('guru_q') }}" placeholder="Cari nama guru..."
                                   class="text-xs rounded-lg border-slate-200 bg-white py-1.5 pl-3 pr-8 w-40 sm:w-52 text-slate-700 focus:ring-purple-600 focus:border-purple-600">
                            <button type="submit" class="absolute right-2 top-2 text-slate-400 hover:text-purple-700">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </button>
                        </div>

                        @if(request()->hasAny(['guru_q', 'guru_mapel']))
                            <a href="{{ route('about', array_merge(request()->only('period_id'))) }}" class="text-xs text-slate-500 hover:text-purple-700 py-1">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-6">
                    @forelse($gurus as $guru)
                        <button type="button"
                                @click="openModal({
                                    nickname: '{{ addslashes($guru->nickname) }}',
                                    fullName: '{{ addslashes($guru->full_name) }}',
                                    role: '{{ addslashes($guru->subject_or_position) }}',
                                    extra: 'Guru & Tenaga Pendidik',
                                    photo: '{{ $guru->photo ? asset('storage/' . $guru->photo) : '' }}',
                                    group: 'Dewan Guru'
                                })"
                                class="bg-white p-3 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-md hover:border-purple-400 transition text-center flex flex-col items-center group cursor-pointer">
                            <div class="aspect-4/5 w-full rounded-xl overflow-hidden bg-slate-100 mb-2 relative">
                                @if($guru->photo)
                                    <img src="{{ asset('storage/' . $guru->photo) }}" alt="Foto {{ $guru->nickname }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-purple-100 text-purple-800 font-bold text-lg">
                                        {{ mb_substr($guru->nickname, 0, 2) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="text-xs font-bold text-slate-900 group-hover:text-purple-700 transition line-clamp-1">{{ $guru->nickname }}</h3>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $guru->subject_or_position }}</p>
                        </button>
                    @empty
                        <div class="col-span-full py-8 text-center text-xs text-slate-400 bg-white rounded-xl border border-slate-200">
                            Tidak ada data guru yang cocok dengan pencarian.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- 5. Founder Jurnalistik Chitra Vidya -->
            <section class="space-y-6">
                <div class="flex items-center justify-between border-b pb-4">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-amber-700">Arsip Sejarah Pendirian</div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Founder Chitra Vidya (6 Orang)</h2>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4 sm:gap-6">
                    @forelse($founders as $founder)
                        <button type="button"
                                @click="openModal({
                                    nickname: '{{ addslashes($founder->nickname) }}',
                                    fullName: '{{ addslashes($founder->full_name) }}',
                                    role: '{{ addslashes($founder->role_title) }}',
                                    extra: '{{ addslashes($founder->founder_batch ?? 'Pendiri Jurnalistik') }}',
                                    photo: '{{ $founder->photo ? asset('storage/' . $founder->photo) : '' }}',
                                    group: 'Founder Jurnalistik'
                                })"
                                class="bg-white p-3 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-md hover:border-amber-400 transition text-center flex flex-col items-center group cursor-pointer">
                            <div class="aspect-4/5 w-full rounded-xl overflow-hidden bg-slate-100 mb-2 relative">
                                @if($founder->photo)
                                    <img src="{{ asset('storage/' . $founder->photo) }}" alt="Foto {{ $founder->nickname }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-amber-100 text-amber-900 font-bold text-lg">
                                        {{ mb_substr($founder->nickname, 0, 2) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="text-xs font-bold text-slate-900 group-hover:text-amber-800 transition line-clamp-1">{{ $founder->nickname }}</h3>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $founder->founder_batch ?? 'Founder' }}</p>
                        </button>
                    @empty
                        <div class="col-span-full py-8 text-center text-xs text-slate-400 bg-white rounded-xl border border-slate-200">
                            Data founder belum dimasukkan ke database.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- Accessible Detail Modal (WCAG 2.2 AA) -->
        <div x-show="activeModal" x-transition.opacity
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
             role="dialog" aria-modal="true" :aria-label="'Detail Anggota ' + modalData.nickname" style="display: none;">
            
            <div @click.outside="closeModal()"
                 class="bg-white w-full max-w-sm rounded-3xl shadow-2xl border border-slate-100 p-6 sm:p-8 text-center relative space-y-4">
                
                <!-- Close Button -->
                <button type="button" @click="closeModal()" x-ref="closeButton"
                        aria-label="Tutup jendela detail anggota"
                        class="absolute top-4 right-4 p-2 text-slate-400 hover:text-slate-700 rounded-full hover:bg-slate-100 transition focus:outline-none focus:ring-2 focus:ring-purple-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <!-- Avatar in Modal -->
                <div class="aspect-4/5 w-28 rounded-2xl overflow-hidden bg-purple-100 mx-auto shadow-md">
                    <template x-if="modalData.photo">
                        <img :src="modalData.photo" :alt="'Foto ' + modalData.fullName" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!modalData.photo">
                        <div class="w-full h-full flex items-center justify-center text-purple-800 font-extrabold text-2xl" x-text="modalData.nickname.substr(0, 2)"></div>
                    </template>
                </div>

                <!-- Info -->
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 uppercase tracking-wider mb-1" x-text="modalData.group"></span>
                    <h3 class="text-lg font-extrabold text-slate-900" x-text="modalData.fullName"></h3>
                    <p class="text-xs font-semibold text-purple-700 mt-0.5">
                        Panggilan: <span x-text="modalData.nickname"></span>
                    </p>
                </div>

                <div class="p-3 bg-slate-50 rounded-xl text-xs text-slate-700 space-y-1">
                    <div><strong>Jabatan / Mapel:</strong> <span x-text="modalData.role"></span></div>
                    <div x-show="modalData.extra"><strong>Bagian:</strong> <span x-text="modalData.extra"></span></div>
                </div>

                <button type="button" @click="closeModal()"
                        class="w-full py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-xl transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</x-public-layout>

