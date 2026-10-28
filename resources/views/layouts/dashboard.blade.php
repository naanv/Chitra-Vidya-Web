<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} · {{ \App\Models\SiteSetting::get('site_name', 'Chitra Vidya') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans text-slate-900 antialiased bg-slate-50" x-data="{ sidebarOpen: false }">
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden backdrop-blur-xs" 
         @click="sidebarOpen = false" 
         style="display: none;"></div>

    <!-- Sidebar Navigation (Locked on the left) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-100 transition-transform duration-300 ease-in-out lg:translate-x-0 flex flex-col h-screen border-r border-slate-800 select-none">
        <!-- Brand Header (Pinned at top of sidebar) -->
        <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('storage/brand/logo-chitravidya.png') }}" 
                     alt="Logo Chitra Vidya" 
                     class="h-8 w-auto object-contain brightness-110">
                <span class="font-bold text-white text-base tracking-tight">Chitra Vidya</span>
            </a>
        </div>

        <!-- User Quick Info (Pinned under brand) -->
        <div class="px-6 py-4 border-b border-slate-800/80 bg-slate-900/60 shrink-0">
            <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
            <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-purple-900/80 text-purple-200 border border-purple-700">
                    {{ auth()->user()->role->label() }}
                </span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-slate-800 text-slate-300">
                    {{ auth()->user()->tipe_akun->label() }}
                </span>
            </div>
        </div>

        <!-- Navigation Links (Scrollable independently without visible scrollbar) -->
        <nav class="flex-1 overflow-y-auto p-4 space-y-1 no-scrollbar [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-purple-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        {{ __('dashboard.menu.overview') }}
                    </a>

                    <!-- Menu Konten -->
                    <div class="pt-4 pb-1 px-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        {{ auth()->user()->role->canPublishDirectly() ? 'Kelola Konten' : 'Konten Saya' }}
                    </div>
                    <a href="{{ route('dashboard.articles.index') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.articles.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            Berita
                        </span>
                        <span class="text-xs bg-slate-800 px-2 py-0.5 rounded text-slate-400" title="{{ auth()->user()->role->canPublishDirectly() ? 'Total semua berita di sistem' : 'Berita karya Anda' }}">
                            {{ auth()->user()->role->canPublishDirectly() ? \App\Models\Article::count() : auth()->user()->articles()->count() }}
                        </span>
                    </a>
                    <a href="{{ route('dashboard.magazines.index') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.magazines.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            Majalah Digital
                        </span>
                        <span class="text-xs bg-slate-800 px-2 py-0.5 rounded text-slate-400" title="{{ auth()->user()->role->canPublishDirectly() ? 'Total semua majalah di sistem' : 'Majalah karya Anda' }}">
                            {{ auth()->user()->role->canPublishDirectly() ? \App\Models\Magazine::count() : auth()->user()->magazines()->count() }}
                        </span>
                    </a>

                    @if(auth()->user()->role->canPublishDirectly())
                        <!-- Editor & Admin Menus -->
                        <div class="pt-4 pb-1 px-3 text-[11px] font-bold tracking-wider text-purple-400 uppercase">
                            Redaksi
                        </div>
                        <a href="{{ route('dashboard.review.index') }}" 
                           class="flex items-center justify-between px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.review.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-5 h-5 opacity-75 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                Antrean Review
                            </span>
                            @php
                                if (auth()->user()->isAdmin()) {
                                    $totalPending = \App\Models\Article::where('status', 'pending')->count() + \App\Models\Magazine::where('status', 'pending')->count();
                                } else {
                                    $assignedPubIds = auth()->user()->publishers()->pluck('publishers.id')->toArray();
                                    $totalPending = \App\Models\Article::where('status', 'pending')->whereIn('publisher_id', $assignedPubIds)->count() + \App\Models\Magazine::where('status', 'pending')->whereIn('publisher_id', $assignedPubIds)->count();
                                }
                            @endphp
                            @if($totalPending > 0)
                                <span class="text-xs font-bold bg-amber-500 text-slate-900 px-2 py-0.5 rounded-full">{{ $totalPending }}</span>
                            @endif
                        </a>
                        <a href="{{ route('dashboard.categories.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.categories.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            Kategori
                        </a>
                    @endif

                    @if(auth()->user()->isAdmin())
                        <!-- Admin Menus -->
                        <div class="pt-4 pb-1 px-3 text-[11px] font-bold tracking-wider text-rose-400 uppercase">
                            Administrator
                        </div>
                        <a href="{{ route('dashboard.users.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.users.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            Pengguna
                        </a>
                        <a href="{{ route('dashboard.publishers.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.publishers.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            Penerbit
                        </a>
                        <a href="{{ route('dashboard.publishers.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.publishers.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            Penerbit
                        </a>
                        <a href="{{ route('dashboard.members.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.members.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Kelola Tentang & Pengurus
                        </a>
                        <a href="{{ route('dashboard.periods.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.periods.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Periode Kepengurusan
                        </a>
                        <a href="{{ route('dashboard.units.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.units.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                            Bidang & Divisi
                        </a>
                        <a href="{{ route('dashboard.settings.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.settings.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Pengaturan Situs
                        </a>
                        <a href="{{ route('dashboard.audit-logs.index') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.audit-logs.*') ? 'bg-purple-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Audit Log
                        </a>
                        <a href="{{ route('dashboard.styleguide') }}" 
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard.styleguide') ? 'bg-purple-700 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 opacity-75 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                            {{ __('dashboard.menu.styleguide') }}
                        </a>
                    @endif
                </nav>

        <!-- Footer Navigation / Logout (Pinned at bottom of sidebar) -->
        <div class="p-4 border-t border-slate-800 space-y-2 shrink-0 bg-slate-950/60">
            <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-md text-xs font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <svg class="w-4 h-4 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                {{ __('dashboard.menu.public_site') }}
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-md text-xs font-semibold text-rose-300 hover:bg-rose-950/50 hover:text-rose-200 transition">
                    <svg class="w-4 h-4 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    {{ __('dashboard.menu.logout') }}
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area (Offset by sidebar width on lg: screens) -->
    <div class="lg:pl-64 flex flex-col min-h-screen">
        <!-- Topbar Header (LOCKED at the top) -->
        <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur-sm border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="lg:hidden text-slate-600 hover:text-slate-900 focus:outline-none p-1 rounded-md hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-base sm:text-lg font-bold text-slate-800 truncate">
                    {{ $header ?? __('dashboard.title') }}
                </h1>
            </div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-block text-xs font-medium text-slate-500">
                        {{ \App\Models\SiteSetting::get('school_name', 'SMK Pariwisata Triatma Jaya Badung') }}
                    </span>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 p-1.5 rounded-full hover:bg-slate-100 transition">
                        <span class="w-8 h-8 rounded-full bg-purple-700 text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </span>
                    </a>
                </div>
            </header>

            <!-- Page Body Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <!-- Status & Success Flash Alert -->
                @if (session('status') || session('success'))
                    <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="font-medium">{{ session('status') ?? session('success') }}</span>
                        </div>
                    </div>
                @endif

                <!-- Error Flash Alert -->
                @if (session('error'))
                    <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
</body>
</html>

