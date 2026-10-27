<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? \App\Models\SiteSetting::get('site_name', 'Chitra Vidya') }} · {{ \App\Models\SiteSetting::get('school_name', 'SMK Pariwisata Triatma Jaya Badung') }}</title>

    <!-- Meta SEO & Canonical -->
    <meta name="description" content="{{ $description ?? 'Media resmi portal berita dan majalah sekolah digital SMK Pariwisata Triatma Jaya Badung, diterbitkan oleh Ekstrakurikuler Jurnalistik Chitra Vidya dan OSIS TJ STAR.' }}">
    <link rel="canonical" href="{{ $canonicalUrl ?? url()->current() }}">
    <link rel="alternate" type="application/rss+xml" title="Feed RSS Berita Chitra Vidya" href="{{ route('rss.feed') }}">

    <!-- Open Graph (WhatsApp / Facebook Preview) -->
    <meta property="og:site_name" content="{{ \App\Models\SiteSetting::get('site_name', 'Chitra Vidya') }}">
    <meta property="og:title" content="{{ $ogTitle ?? ($title ?? \App\Models\SiteSetting::get('site_name', 'Chitra Vidya')) }}">
    <meta property="og:description" content="{{ $ogDescription ?? ($description ?? 'Media resmi portal berita dan majalah sekolah digital SMK Pariwisata Triatma Jaya Badung.') }}">
    <meta property="og:url" content="{{ $ogUrl ?? url()->current() }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('storage/brand/logo-chitravidya.png') }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="{{ $twitterCard ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $ogTitle ?? ($title ?? \App\Models\SiteSetting::get('site_name', 'Chitra Vidya')) }}">
    <meta name="twitter:description" content="{{ $ogDescription ?? ($description ?? 'Media resmi portal berita dan majalah sekolah digital SMK Pariwisata Triatma Jaya Badung.') }}">
    <meta name="twitter:image" content="{{ $ogImage ?? asset('storage/brand/logo-chitravidya.png') }}">

    @stack('structured_data')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|merriweather:400,400i,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 antialiased bg-white" x-data="{ mobileMenuOpen: false }">
    <!-- Main Public Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand / Logo (Left) -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('storage/brand/logo-chitravidya.png') }}" 
                         alt="Logo Chitra Vidya" 
                         class="h-12 w-auto object-contain group-hover:scale-105 transition-transform duration-200">
                    <div class="flex flex-col">
                        <span class="text-xl font-extrabold tracking-tight text-purple-900 group-hover:text-purple-700 transition">
                            Chitra Vidya
                        </span>
                        <span class="text-[11px] font-medium tracking-wide text-slate-500 uppercase">
                            Media Jurnalistik & OSIS
                        </span>
                    </div>
                </a>

                <!-- Navigation Links (Desktop) -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-700">
                    <a href="{{ route('home') }}" class="hover:text-purple-700 transition {{ request()->routeIs('home') ? 'text-purple-700' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('articles.index') }}" class="hover:text-purple-700 transition {{ request()->routeIs('articles.*') ? 'text-purple-700' : '' }}">
                        Berita
                    </a>
                    <a href="{{ route('magazines.index') }}" class="hover:text-purple-700 transition {{ request()->routeIs('magazines.*') ? 'text-purple-700' : '' }}">
                        Majalah
                    </a>
                    <a href="{{ route('about') }}" class="hover:text-purple-700 transition {{ request()->routeIs('about') ? 'text-purple-700' : '' }}">
                        Tentang Kami
                    </a>
                </nav>

                <!-- Auth / Search Actions -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded-full shadow-sm transition">
                            Dashboard
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="text-xs font-bold text-slate-700 hover:text-purple-900 px-3 py-2 rounded-md hover:bg-slate-100 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold rounded-full shadow-sm transition">
                            Kirim Karya
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 text-slate-600 hover:text-slate-900 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden border-b border-slate-200 bg-white px-4 pt-2 pb-6 space-y-3" style="display: none;">
            <a href="{{ route('home') }}" class="block text-sm font-semibold text-slate-800 py-1.5">Beranda</a>
            <a href="{{ route('articles.index') }}" class="block text-sm font-semibold text-slate-800 py-1.5">Berita</a>
            <a href="{{ route('magazines.index') }}" class="block text-sm font-semibold text-slate-800 py-1.5">Majalah</a>
            <a href="{{ route('about') }}" class="block text-sm font-semibold text-slate-800 py-1.5">Tentang Kami</a>
            <div class="pt-4 border-t flex flex-col gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="w-full text-center py-2 bg-purple-700 text-white text-xs font-bold rounded-md">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center py-2 border border-slate-300 text-slate-800 text-xs font-bold rounded-md">
                        Masuk Kontributor
                    </a>
                    <a href="{{ route('register') }}" class="w-full text-center py-2 bg-purple-700 text-white text-xs font-bold rounded-md">
                        Daftar Akun Kontributor
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Public Page Slot -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Public Footer -->
    <footer class="bg-slate-950 text-slate-400 text-xs border-t border-slate-900 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                <!-- Col 1: Brand & Logos -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('storage/brand/logo-chitravidya.png') }}" alt="Logo Chitra Vidya" class="h-10 w-auto object-contain brightness-125">
                        <span class="text-white font-extrabold text-lg tracking-tight">Chitra Vidya</span>
                    </div>
                    <p class="text-slate-400 text-xs leading-relaxed max-w-md">
                        {{ \App\Models\SiteSetting::get('publisher_name') }}, {{ \App\Models\SiteSetting::get('school_name') }}.
                        Wadah kreativitas jurnalistik, publikasi karya siswa, dan majalah digital resmi sekolah.
                    </p>
                    <div class="flex items-center gap-4 pt-2">
                        <img src="{{ asset('storage/brand/logo-sekolah.jpg') }}" alt="Logo SMK Pariwisata Triatma Jaya Badung" class="h-9 w-auto rounded-full object-contain">
                        <img src="{{ asset('storage/brand/logo-osis.jpg') }}" alt="Logo OSIS TJ STAR" class="h-9 w-auto rounded-full object-contain">
                    </div>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div>
                    <h4 class="text-white font-bold text-xs uppercase tracking-wider mb-3">Navigasi Redaksi</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-purple-300 transition">Beranda Utama</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-purple-300 transition">Indeks Berita</a></li>
                        <li><a href="{{ route('articles.index', ['publisher' => 'jurnalistik']) }}" class="hover:text-purple-300 transition">Kanal Jurnalistik</a></li>
                        <li><a href="{{ route('articles.index', ['publisher' => 'osis']) }}" class="hover:text-purple-300 transition">Kanal OSIS TJ STAR</a></li>
                    </ul>
                </div>

                <!-- Col 3: Portal & Login -->
                <div>
                    <h4 class="text-white font-bold text-xs uppercase tracking-wider mb-3">Civitas Akademika</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="{{ route('login') }}" class="hover:text-purple-300 transition">Login Kontributor & Redaksi</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-purple-300 transition">Pendaftaran Kontributor Baru</a></li>
                        <li><a href="{{ \App\Models\SiteSetting::get('school_url', 'https://smktriatmajaya.sch.id') }}" target="_blank" class="hover:text-purple-300 transition">Website Resmi Sekolah &rarr;</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-900 flex flex-col sm:flex-row items-center justify-between text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} {{ \App\Models\SiteSetting::get('site_name', 'Chitra Vidya') }} &bull; {{ \App\Models\SiteSetting::get('school_name') }}. All rights reserved.</p>
                <p class="text-[11px]">Diterbitkan resmi oleh Ekstrakurikuler Jurnalistik & OSIS TJ STAR</p>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>

