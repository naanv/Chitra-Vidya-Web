<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-4 text-center">
        <h2 class="text-xl font-bold text-gray-900">Masuk ke Dashboard</h2>
        <p class="text-xs text-gray-600 mt-1">Chitra Vidya · SMK Pariwisata Triatma Jaya Badung</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-purple-700 shadow-sm focus:ring-purple-600" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat sesi saya</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-purple-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-600" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif

            <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-semibold text-xs uppercase tracking-widest rounded-md shadow focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Masuk
            </button>
        </div>

        <div class="mt-6 border-t pt-4 text-center">
            <p class="text-xs text-gray-600">
                Belum memiliki akun kontributor?
                <a href="{{ route('register') }}" class="font-semibold text-purple-700 hover:text-purple-900 underline">Daftar dengan kode undangan</a>
            </p>
        </div>
    </form>
</x-guest-layout>
