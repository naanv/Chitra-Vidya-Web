<section>
    <header>
        <h2 class="text-lg font-medium text-brand-black">
            Autentikasi Dua Langkah (2FA TOTP)
        </h2>

        <p class="mt-1 text-sm text-brand-neutral-600">
            Tambahkan lapisan keamanan tambahan ke akun Anda dengan memverifikasi kode 6 digit dari aplikasi autentikasi saat masuk.
        </p>
    </header>

    <div class="mt-4">
        @if ($user->hasEnabledTwoFactor())
            <div class="flex items-center gap-2 mb-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                    Aktif
                </span>
                <span class="text-xs text-brand-neutral-500">
                    Dikonfirmasi pada {{ $user->two_factor_confirmed_at?->translatedFormat('d F Y H:i') ?? '-' }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('two-factor.recovery-codes') }}" class="inline-flex items-center px-4 py-2 border border-brand-neutral-300 rounded-md font-semibold text-xs text-brand-neutral-700 uppercase tracking-widest shadow-sm hover:bg-brand-neutral-50 focus:outline-none focus:ring-2 focus:ring-brand-purple focus:ring-offset-2">
                    Lihat / Buat Ulang Kode Pemulihan
                </a>

                @if ($user->isAdmin())
                    <p class="text-xs text-brand-purple font-medium">
                        * Administrator wajib mengaktifkan 2FA secara permanen sesuai kebijakan keamanan PRD.
                    </p>
                @else
                    <form method="POST" action="{{ route('two-factor.disable') }}" onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan 2FA? Keamanan akun Anda akan berkurang.');">
                        @csrf
                        @method('DELETE')
                        <div class="flex items-center gap-2">
                            <input type="password" name="current_password" placeholder="Kata sandi untuk konfirmasi" required class="border-brand-neutral-300 text-xs rounded-md shadow-sm">
                            <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none">
                                Nonaktifkan
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        @else
            <div class="flex items-center gap-2 mb-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                    Nonaktif
                </span>
                @if ($user->isAdmin())
                    <span class="text-xs text-red-600 font-semibold">
                        (Wajib diaktifkan untuk peran Administrator)
                    </span>
                @endif
            </div>

            <a href="{{ route('two-factor.setup') }}" class="inline-flex items-center px-4 py-2 bg-brand-purple border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-brand-purple-800 focus:bg-brand-purple-800 active:bg-brand-purple-900 focus:outline-none focus:ring-2 focus:ring-brand-purple focus:ring-offset-2 transition ease-in-out duration-150">
                Aktifkan 2FA Sekarang
            </a>
        @endif
    </div>
</section>

