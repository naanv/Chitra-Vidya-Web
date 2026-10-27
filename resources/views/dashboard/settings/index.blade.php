<x-dashboard-layout>
    <x-slot name="header">
        Pengaturan Situs & Identitas Sekolah
    </x-slot>

    <div class="max-w-4xl space-y-6">
        @if(session('status'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-lg flex items-center justify-between">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-lg border border-slate-200 p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-3 mb-6">
                Informasi Portal & Identitas Sekolah
            </h2>

            <form method="POST" action="{{ route('dashboard.settings.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="site_name" value="Nama Situs / Media" />
                        <x-text-input id="site_name" name="site_name" type="text" class="mt-1 block w-full text-sm" :value="old('site_name', $settings['site_name'])" required />
                        <p class="text-[11px] text-slate-500 mt-1">Nama portal yang tampil di judul dan header.</p>
                        <x-input-error :messages="$errors->get('site_name')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="publisher_name" value="Nama Penerbit / Redaksi" />
                        <x-text-input id="publisher_name" name="publisher_name" type="text" class="mt-1 block w-full text-sm" :value="old('publisher_name', $settings['publisher_name'])" required />
                        <p class="text-[11px] text-slate-500 mt-1">Organisasi gabungan penerbit media resmi.</p>
                        <x-input-error :messages="$errors->get('publisher_name')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="school_name" value="Nama Lengkap Sekolah" />
                        <x-text-input id="school_name" name="school_name" type="text" class="mt-1 block w-full text-sm" :value="old('school_name', $settings['school_name'])" required />
                        <x-input-error :messages="$errors->get('school_name')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="osis_name" value="Nama Organisasi OSIS" />
                        <x-text-input id="osis_name" name="osis_name" type="text" class="mt-1 block w-full text-sm" :value="old('osis_name', $settings['osis_name'])" required />
                        <x-input-error :messages="$errors->get('osis_name')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="school_url" value="Website Resmi Sekolah" />
                        <x-text-input id="school_url" name="school_url" type="url" class="mt-1 block w-full text-sm" :value="old('school_url', $settings['school_url'])" />
                        <x-input-error :messages="$errors->get('school_url')" class="mt-1" />
                    </div>

                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                        <x-input-label for="invite_code" value="Kode Undangan Pendaftaran Akun" class="text-purple-900 font-bold" />
                        <x-text-input id="invite_code" name="invite_code" type="text" class="mt-1 block w-full text-sm font-mono tracking-wider font-bold text-purple-900" :value="old('invite_code', $settings['invite_code'])" required />
                        <p class="text-[11px] text-purple-700 mt-1">
                            * Wajib dimasukkan siswa dan guru saat mendaftar akun kontributor baru. Dapat diganti kapan saja oleh admin.
                        </p>
                        <x-input-error :messages="$errors->get('invite_code')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="contact_email" value="Email Kontak Redaksi" />
                        <x-text-input id="contact_email" name="contact_email" type="email" class="mt-1 block w-full text-sm" :value="old('contact_email', $settings['contact_email'])" />
                        <x-input-error :messages="$errors->get('contact_email')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="contact_phone" value="No. Telepon / WhatsApp Redaksi" />
                        <x-text-input id="contact_phone" name="contact_phone" type="text" class="mt-1 block w-full text-sm" :value="old('contact_phone', $settings['contact_phone'])" />
                        <x-input-error :messages="$errors->get('contact_phone')" class="mt-1" />
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-200 flex justify-end">
                    <x-primary-button>
                        Simpan Pengaturan
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>

