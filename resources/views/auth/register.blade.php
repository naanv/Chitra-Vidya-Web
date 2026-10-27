<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-xl font-bold text-gray-900">Pendaftaran Kontributor</h2>
        <p class="text-xs text-gray-600 mt-1">Khusus Civitas Akademika SMK Pariwisata Triatma Jaya Badung</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Kode Undangan -->
        <div>
            <x-input-label for="invite_code" value="Kode Undangan Sekolah" />
            <x-text-input id="invite_code" class="block mt-1 w-full uppercase font-mono tracking-wider border-purple-300 focus:border-purple-600 focus:ring-purple-600" type="text" name="invite_code" :value="old('invite_code')" required autofocus placeholder="Contoh: CHITRAVIDYA2026" />
            <p class="text-xs text-gray-500 mt-1">Dapatkan kode undangan dari guru pembina jurnalistik/OSIS.</p>
            <x-input-error :messages="$errors->get('invite_code')" class="mt-2" />
        </div>

        <!-- Name -->
        <div class="mt-4">
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autocomplete="name" placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Tipe Akun -->
        <div class="mt-4">
            <x-input-label for="tipe_akun" value="Tipe Akun" />
            <select id="tipe_akun" name="tipe_akun" class="block mt-1 w-full border-gray-300 focus:border-purple-600 focus:ring-purple-600 rounded-md shadow-sm">
                <option value="siswa" {{ old('tipe_akun') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                <option value="guru" {{ old('tipe_akun') === 'guru' ? 'selected' : '' }}>Guru / Tenaga Pendidik</option>
            </select>
            <x-input-error :messages="$errors->get('tipe_akun')" class="mt-2" />
        </div>

        <!-- Kelas atau Mapel -->
        <div class="mt-4">
            <x-input-label for="kelas_atau_mapel" value="Kelas (Siswa) atau Mata Pelajaran (Guru)" />
            <x-text-input id="kelas_atau_mapel" class="block mt-1 w-full" type="text" name="kelas_atau_mapel" :value="old('kelas_atau_mapel')" placeholder="Misal: XII Perhotelan 1 atau Bahasa Indonesia" />
            <x-input-error :messages="$errors->get('kelas_atau_mapel')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-purple-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-600" href="{{ route('login') }}">
                Sudah punya akun? Masuk
            </a>

            <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-semibold text-xs uppercase tracking-widest rounded-md shadow focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Daftar Akun
            </button>
        </div>
    </form>
</x-guest-layout>
