<x-guest-layout>
    <div x-data="{ recovery: false }">
        <div class="mb-4 text-center">
            <h2 class="text-xl font-bold font-serif text-brand-black">Verifikasi Dua Langkah</h2>
            <p class="mt-1 text-sm text-brand-neutral-600" x-show="!recovery">
                Masukkan kode autentikasi 6 digit dari aplikasi autentikator Anda.
            </p>
            <p class="mt-1 text-sm text-brand-neutral-600" x-show="recovery" x-cloak>
                Masukkan salah satu kode pemulihan darurat Anda.
            </p>
        </div>

        <form method="POST" action="{{ route('two-factor.challenge.verify') }}" class="space-y-4">
            @csrf

            <div x-show="!recovery">
                <x-input-label for="code" value="Kode Autentikasi 6 Digit" />
                <x-text-input id="code" class="block mt-1 w-full text-center tracking-widest font-mono text-xl" type="text" name="code" inputmode="numeric" maxlength="6" autofocus placeholder="000000" />
                <x-input-error :messages="$errors->get('code')" class="mt-2" />
            </div>

            <div x-show="recovery" x-cloak>
                <x-input-label for="recovery_code" value="Kode Pemulihan Darurat" />
                <x-text-input id="recovery_code" class="block mt-1 w-full font-mono text-center" type="text" name="recovery_code" placeholder="xxxxxxxxxx-xxxxxxxxxx" />
                <x-input-error :messages="$errors->get('recovery_code')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between pt-2">
                <button type="button" @click="recovery = !recovery" class="text-xs text-brand-purple hover:underline">
                    <span x-show="!recovery">Gunakan kode pemulihan</span>
                    <span x-show="recovery" x-cloak>Gunakan kode autentikator</span>
                </button>

                <x-primary-button>
                    Verifikasi
                </x-primary-button>
            </div>
        </form>

        <div class="mt-6 pt-4 border-t border-brand-neutral-200 text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-brand-neutral-500 hover:text-brand-black underline">
                    Keluar dari akun
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>

