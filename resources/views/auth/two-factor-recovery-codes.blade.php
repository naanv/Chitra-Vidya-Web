<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-xl font-bold font-serif text-brand-black">Kode Pemulihan Darurat (Recovery Codes)</h2>
        <p class="mt-1 text-sm text-brand-neutral-600">
            Simpan kode-kode pemulihan ini di tempat yang aman. Setiap kode hanya dapat digunakan satu kali apabila Anda kehilangan perangkat autentikasi.
        </p>
    </div>

    @if (session('status') === '2fa-enabled-successfully')
        <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded text-sm text-emerald-800">
            Autentikasi Dua Langkah (2FA) berhasil diaktifkan untuk akun Anda!
        </div>
    @elseif (session('status') === 'recovery-codes-regenerated')
        <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded text-sm text-blue-800">
            Kode pemulihan baru berhasil dibuat. Kode lama sudah tidak berlaku lagi.
        </div>
    @endif

    <div class="space-y-6">
        <div class="bg-brand-neutral-900 text-brand-neutral-100 p-4 rounded-lg font-mono text-sm grid grid-cols-1 sm:grid-cols-2 gap-2 select-all">
            @forelse ($recoveryCodes as $code)
                <div class="p-1 bg-brand-neutral-800 rounded text-center tracking-wider">{{ $code }}</div>
            @empty
                <div class="col-span-2 text-center text-brand-neutral-400 py-2">Tidak ada kode pemulihan tersimpan. Silakan buat kode baru.</div>
            @endforelse
        </div>

        <div class="flex flex-col sm:flex-row gap-3 items-center justify-between pt-2">
            <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}">
                @csrf
                <button type="submit" class="text-xs text-brand-neutral-600 hover:text-brand-black underline">
                    Buat Ulang Kode Baru
                </button>
            </form>

            <a href="{{ route('dashboard') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-brand-purple text-white font-medium text-sm rounded-md hover:bg-brand-purple-800 transition">
                Selesai & Buka Dashboard
            </a>
        </div>
    </div>
</x-guest-layout>

