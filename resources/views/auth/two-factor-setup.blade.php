<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-xl font-bold font-serif text-brand-black">Pengaturan Autentikasi Dua Langkah (2FA)</h2>
        <p class="mt-1 text-sm text-brand-neutral-600">
            Tingkatkan keamanan akun Anda dengan verifikasi berbasis TOTP.
        </p>
    </div>

    @if (session('warning'))
        <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded text-sm text-amber-800">
            {{ session('warning') }}
        </div>
    @endif

    <div class="space-y-6">
        <div class="bg-brand-neutral-50 p-4 rounded-lg border border-brand-neutral-200 text-sm text-brand-neutral-700">
            <p class="font-medium text-brand-black mb-2">Langkah Pengaturan:</p>
            <ol class="list-decimal list-inside space-y-1">
                <li>Buka aplikasi autentikator di ponsel Anda (mis. Google Authenticator, Microsoft Authenticator).</li>
                <li>Pindai kode QR di bawah ini atau masukkan kunci rahasia secara manual.</li>
                <li>Ketik 6 digit kode yang tampil di aplikasi untuk menyelesaikan konfigurasi.</li>
            </ol>
        </div>

        <div class="flex justify-center p-4 bg-white rounded-lg border border-brand-neutral-200 shadow-sm">
            <div class="w-48 h-48 flex items-center justify-center">
                {!! $qrCodeSvg !!}
            </div>
        </div>

        <div class="bg-brand-neutral-100 p-3 rounded border border-brand-neutral-200 text-center">
            <span class="text-xs uppercase tracking-wider text-brand-neutral-600 block mb-1">Kunci Rahasia Manual</span>
            <code class="font-mono text-sm font-bold text-brand-purple-900 select-all">{{ $secret }}</code>
        </div>

        <form method="POST" action="{{ route('two-factor.confirm') }}" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="code" value="Masukkan Kode 6 Digit" />
                <x-text-input id="code" class="block mt-1 w-full text-center tracking-widest font-mono text-lg" type="text" name="code" inputmode="numeric" maxlength="6" autofocus placeholder="000000" required />
                <x-input-error :messages="$errors->get('code')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('profile.edit') }}" class="text-sm text-brand-neutral-600 hover:text-brand-black underline">
                    Batal
                </a>

                <x-primary-button>
                    Verifikasi & Aktifkan
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>

