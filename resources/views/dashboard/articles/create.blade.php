<x-dashboard-layout>
    <x-slot name="header">
        Tulis Berita Baru
    </x-slot>

    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Buat Berita Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Simpan sebagai draf atau ajukan langsung ke antrean review redaksi.</p>
            </div>
            <a href="{{ route('dashboard.articles.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 underline">
                &larr; Kembali ke Daftar Berita
            </a>
        </div>

        <form action="{{ route('dashboard.articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('dashboard.articles._form')
        </form>
    </div>
</x-dashboard-layout>

