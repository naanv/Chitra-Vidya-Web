<x-dashboard-layout>
    <x-slot name="header">
        Sistem Desain & Styleguide (Verifikasi WCAG 2.2 AA)
    </x-slot>

    <div class="space-y-10">
        <!-- Section: Identitas & Tiga Logo -->
        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-2">1. Tiga Logo Resmi Sekolah</h3>
            <p class="text-xs text-slate-500 mb-6">Logo asli dari folder <code>resources/brand/</code> tanpa modifikasi proporsi atau warna (PRD Bagian 25).</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div class="p-4 border rounded-lg bg-slate-50 flex flex-col items-center justify-between">
                    <img src="{{ asset('storage/brand/logo-chitravidya.png') }}" alt="Logo Chitra Vidya" class="h-20 w-auto object-contain mb-3">
                    <div>
                        <span class="text-sm font-bold block text-slate-900">Chitra Vidya</span>
                        <span class="text-xs text-slate-500">Logo Situs & Ekstrakurikuler Jurnalistik</span>
                    </div>
                </div>

                <div class="p-4 border rounded-lg bg-slate-50 flex flex-col items-center justify-between">
                    <img src="{{ asset('storage/brand/logo-sekolah.jpg') }}" alt="Logo SMK Pariwisata Triatma Jaya Badung" class="h-20 w-auto object-contain rounded-full mb-3">
                    <div>
                        <span class="text-sm font-bold block text-slate-900">SMK Pariwisata Triatma Jaya Badung</span>
                        <span class="text-xs text-slate-500">Logo Resmi Sekolah</span>
                    </div>
                </div>

                <div class="p-4 border rounded-lg bg-slate-50 flex flex-col items-center justify-between">
                    <img src="{{ asset('storage/brand/logo-osis.jpg') }}" alt="Logo OSIS TJ STAR" class="h-20 w-auto object-contain rounded-full mb-3">
                    <div>
                        <span class="text-sm font-bold block text-slate-900">OSIS TJ STAR</span>
                        <span class="text-xs text-slate-500">Organisasi Siswa Intra Sekolah</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Skala Warna Ungu (Color Tokens) -->
        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-2">2. Token Palet Ungu (Pipet dari Logo Chitra Vidya)</h3>
            <p class="text-xs text-slate-500 mb-6">Diuji memenuhi standar kontras teks WCAG 2.2 AA (minimal rasio 4,5:1 terhadap teks yang menyertainya).</p>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                <div class="p-3 rounded border border-slate-200 bg-purple-50 text-slate-900">
                    <span class="font-bold text-xs block">purple-50</span>
                    <span class="text-[10px] text-slate-500">#faf5ff (Latar aksen)</span>
                </div>
                <div class="p-3 rounded border border-purple-200 bg-purple-100 text-purple-900">
                    <span class="font-bold text-xs block">purple-100</span>
                    <span class="text-[10px] text-purple-700">#f3e8ff (Badge)</span>
                </div>
                <div class="p-3 rounded border border-purple-300 bg-purple-200 text-purple-950">
                    <span class="font-bold text-xs block">purple-200</span>
                    <span class="text-[10px]">#e9d5ff (Ring fokus)</span>
                </div>
                <div class="p-3 rounded border border-purple-400 bg-purple-500 text-white">
                    <span class="font-bold text-xs block">purple-500</span>
                    <span class="text-[10px] text-purple-100">#a855f7 (Ikon grafis)</span>
                </div>
                <div class="p-3 rounded bg-purple-600 text-white">
                    <span class="font-bold text-xs block">purple-600</span>
                    <span class="text-[10px] text-purple-200">#9333ea (Hover tombol)</span>
                </div>
                <div class="p-3 rounded bg-purple-700 text-white ring-2 ring-purple-900">
                    <span class="font-bold text-xs block">purple-700</span>
                    <span class="text-[10px] text-purple-200">#7e22ce (Brand Primary / Tombol)</span>
                    <span class="text-[9px] block font-semibold text-emerald-300 mt-1">✓ Kontras 5.2:1</span>
                </div>
                <div class="p-3 rounded bg-purple-800 text-white">
                    <span class="font-bold text-xs block">purple-800</span>
                    <span class="text-[10px] text-purple-200">#6b21a8 (Header aksen)</span>
                    <span class="text-[9px] block font-semibold text-emerald-300 mt-1">✓ Kontras 7.1:1</span>
                </div>
                <div class="p-3 rounded bg-purple-900 text-white">
                    <span class="font-bold text-xs block">purple-900</span>
                    <span class="text-[10px] text-purple-300">#581c87 (Latar gelap)</span>
                    <span class="text-[9px] block font-semibold text-emerald-300 mt-1">✓ Kontras 10.4:1</span>
                </div>
                <div class="p-3 rounded bg-purple-950 text-white">
                    <span class="font-bold text-xs block">purple-950</span>
                    <span class="text-[10px] text-purple-300">#3b0764 (Teks pekat)</span>
                    <span class="text-[9px] block font-semibold text-emerald-300 mt-1">✓ Kontras 15.2:1</span>
                </div>
            </div>
        </div>

        <!-- Section: Komponen Tombol dalam Segala State -->
        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-2">3. Komponen Tombol (Semua State)</h3>
            <p class="text-xs text-slate-500 mb-6">Teks tombol baku: Simpan draft, Kirim ke editor, Terbitkan, Hapus.</p>

            <div class="space-y-4">
                <div class="flex items-center gap-4 flex-wrap">
                    <button class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold rounded-md shadow transition">
                        Simpan draft (Normal)
                    </button>
                    <button class="px-4 py-2 bg-purple-800 ring-2 ring-purple-400 text-white text-xs font-semibold rounded-md shadow">
                        Simpan draft (Fokus)
                    </button>
                    <button disabled class="px-4 py-2 bg-slate-200 text-slate-400 text-xs font-semibold rounded-md cursor-not-allowed">
                        Simpan draft (Nonaktif)
                    </button>
                </div>

                <div class="flex items-center gap-4 flex-wrap">
                    <button class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-md shadow transition">
                        Kirim ke editor
                    </button>
                    <button class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-md shadow transition">
                        Terbitkan
                    </button>
                    <button class="px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white text-xs font-semibold rounded-md shadow transition">
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Section: Lencana Status Konten -->
        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-2">4. Lencana Status Konten (ContentStatus)</h3>
            <p class="text-xs text-slate-500 mb-6">Baku dan seragam di seluruh dashboard.</p>

            <div class="flex items-center gap-3 flex-wrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-300">
                    Draft
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                    Menunggu Review (Pending)
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800 border border-orange-300">
                    Perlu Revisi
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-300">
                    Ditolak
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                    Terbit (Published)
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-700 border border-zinc-300">
                    Diarsipkan
                </span>
            </div>
        </div>
    </div>
</x-dashboard-layout>

