<x-dashboard-layout>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('dashboard.magazines.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-purple-700 hover:text-purple-900 mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Daftar Majalah
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Unggah Majalah Digital</h1>
                <p class="text-sm text-slate-500">Unggah naskah PDF majalah sekolah untuk dikonversi menjadi flipbook digital interaktif.</p>
            </div>
        </div>

        <form action="{{ route('dashboard.magazines.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('dashboard.magazines._form', [
                'magazine' => null,
                'categories' => $categories,
                'publishers' => $publishers,
            ])
        </form>
    </div>
</x-dashboard-layout>

