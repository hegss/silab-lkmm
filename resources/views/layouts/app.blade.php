<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SILAB Kampus') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased bg-[#f4f6f9] text-slate-800">
    @php
        $user = auth()->user();
        $isStaff = $user && ($user->isAdmin() || $user->isAssistant());
        $initials = collect(explode(' ', trim($user->name ?? 'U')))
            ->filter()
            ->take(2)
            ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        // Deteksi status aktif untuk setiap grup menu
        $isDashboardActive = request()->routeIs('dashboard');
        $isLabActive = request()->routeIs('lab.*') || request()->is('lab*');
        $isJadwalActive = request()->routeIs('jadwal.*') || request()->is('jadwal*');
        $isUserActive = request()->routeIs('users.*') || request()->is('pengguna*');
        $isProfileActive = request()->routeIs('profile');
        $isMoreActive = $isUserActive || $isProfileActive;
    @endphp

    <div x-data="{ mobileSheet: null }" @keydown.escape.window="mobileSheet = null"
        class="h-screen overflow-hidden flex flex-col md:flex-row">

        <!-- SIDEBAR DESKTOP -->
        <aside
            class="hidden md:flex md:flex-col md:w-64 h-full bg-white border-r border-slate-200/80 shrink-0 shadow-[2px_0_12px_-4px_rgba(0,0,0,0.03)]">

            <!-- 1. Logo / Brand Header (Fixed di Atas) -->
            <div class="pt-6 pb-5 px-5 flex flex-col items-center border-b border-slate-100 shrink-0">
                <x-application-logo class="w-12 h-12" />
                <span class="mt-3 text-sm font-bold tracking-wide text-slate-800">
                    SILAB <span class="text-blue-600">LKMM</span>
                </span>
                <span
                    class="mt-1 text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 capitalize">
                    {{ $user->role }}
                </span>
            </div>

            <!-- 2. Navigasi Menu Utama (Hanya Bagian Ini yang Bisa Di-scroll) -->
            <nav class="flex-1 min-h-0 overflow-y-auto sidebar-scroll px-3.5 py-4 space-y-1.5 text-sm">
                <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" wire:navigate
                    class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200
                    {{ $isDashboardActive
                        ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20'
                        : 'text-slate-600 hover:bg-blue-50/70 hover:text-blue-700' }}">
                    <svg class="w-4 h-4 shrink-0 transition-colors {{ $isDashboardActive ? 'text-white' : 'text-slate-400 group-hover:text-blue-600' }}"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                @if ($isStaff)
                    <!-- Dropdown 1: Lab & Inventaris -->
                    <div x-data="{ open: {{ $isLabActive ? 'true' : 'false' }} }" class="space-y-1">
                        <button type="button" @click="open = !open"
                            class="w-full group flex items-center justify-between px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200
                            {{ $isLabActive
                                ? 'bg-blue-50 text-blue-700 font-semibold'
                                : 'text-slate-600 hover:bg-blue-50/70 hover:text-blue-700' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0 transition-colors {{ $isLabActive ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span>Lab & Inventaris</span>
                            </span>
                            <svg class="w-4 h-4 transition-transform duration-200 {{ $isLabActive ? 'text-blue-600' : 'text-slate-400' }}"
                                :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="open" x-collapse class="pl-4 pr-1 py-1">
                            <div class="border-l-2 border-slate-100 pl-3 space-y-1 text-xs">
                                <a href="{{ route('lab.index') }}" wire:navigate
                                    class="flex items-center gap-2.5 py-2 px-3 rounded-lg font-medium transition-all
                                    {{ request()->routeIs('lab.index')
                                        ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/20'
                                        : 'text-slate-500 hover:bg-blue-50/60 hover:text-blue-700' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('lab.index') ? 'bg-white' : 'bg-slate-300' }}"></span>
                                    <span>Data Ruangan Lab</span>
                                </a>
                                <a href="{{ route('lab.denah') }}" wire:navigate
                                    class="flex items-center gap-2.5 py-2 px-3 rounded-lg font-medium transition-all
                                    {{ request()->routeIs('lab.denah')
                                        ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/20'
                                        : 'text-slate-500 hover:bg-blue-50/60 hover:text-blue-700' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('lab.denah') ? 'bg-white' : 'bg-slate-300' }}"></span>
                                    <span>Denah & Unit PC</span>
                                </a>
                                <a href="{{ route('lab.laporan-kerusakan') }}" wire:navigate
                                    class="flex items-center gap-2.5 py-2 px-3 rounded-lg font-medium transition-all
                                    {{ request()->routeIs('lab.laporan-kerusakan*')
                                        ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/20'
                                        : 'text-slate-500 hover:bg-blue-50/60 hover:text-blue-700' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('lab.laporan-kerusakan*') ? 'bg-white' : 'bg-slate-300' }}"></span>
                                    <span>Laporan Kerusakan</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown 2: Jadwal, Piket & Rekap -->
                    <div x-data="{ open: {{ $isJadwalActive ? 'true' : 'false' }} }" class="space-y-1">
                        <button type="button" @click="open = !open"
                            class="w-full group flex items-center justify-between px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200
                            {{ $isJadwalActive
                                ? 'bg-blue-50 text-blue-700 font-semibold'
                                : 'text-slate-600 hover:bg-blue-50/70 hover:text-blue-700' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0 transition-colors {{ $isJadwalActive ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Jadwal & Rekap</span>
                            </span>
                            <svg class="w-4 h-4 transition-transform duration-200 {{ $isJadwalActive ? 'text-blue-600' : 'text-slate-400' }}"
                                :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="open" x-collapse class="pl-4 pr-1 py-1">
                            <div class="border-l-2 border-slate-100 pl-3 space-y-1 text-xs">
                                <a href="{{ route('jadwal.praktikum') }}" wire:navigate
                                    class="flex items-center gap-2.5 py-2 px-3 rounded-lg font-medium transition-all
                                    {{ request()->routeIs('jadwal.praktikum*')
                                        ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/20'
                                        : 'text-slate-500 hover:bg-blue-50/60 hover:text-blue-700' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('jadwal.praktikum*') ? 'bg-white' : 'bg-slate-300' }}"></span>
                                    <span>Jadwal & Klaim Praktikum</span>
                                </a>
                                <a href="{{ route('jadwal.absensi') }}" wire:navigate
                                    class="flex items-center gap-2.5 py-2 px-3 rounded-lg font-medium transition-all
                                    {{ request()->routeIs('jadwal.absensi*')
                                        ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/20'
                                        : 'text-slate-500 hover:bg-blue-50/60 hover:text-blue-700' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('jadwal.absensi*') ? 'bg-white' : 'bg-slate-300' }}"></span>
                                    <span>Absensi Aslab</span>
                                </a>
                                <a href="{{ route('jadwal.klaim-piket') }}" wire:navigate
                                    class="flex items-center gap-2.5 py-2 px-3 rounded-lg font-medium transition-all
                                    {{ request()->routeIs('jadwal.klaim-piket*')
                                        ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/20'
                                        : 'text-slate-500 hover:bg-blue-50/60 hover:text-blue-700' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('jadwal.klaim-piket*') ? 'bg-white' : 'bg-slate-300' }}"></span>
                                    <span>Klaim Piket</span>
                                </a>
                                <a href="{{ route('jadwal.piket') }}" wire:navigate
                                    class="flex items-center gap-2.5 py-2 px-3 rounded-lg font-medium transition-all
                                    {{ request()->routeIs('jadwal.piket*')
                                        ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/20'
                                        : 'text-slate-500 hover:bg-blue-50/60 hover:text-blue-700' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('jadwal.piket*') ? 'bg-white' : 'bg-slate-300' }}"></span>
                                    <span>Absensi Piket (3 Shift)</span>
                                </a>
                                <a href="#" wire:navigate
                                    class="flex items-center gap-2.5 py-2 px-3 rounded-lg font-medium transition-all
                                    {{ request()->routeIs('jadwal.rekap*')
                                        ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/20'
                                        : 'text-slate-500 hover:bg-blue-50/60 hover:text-blue-700' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('jadwal.rekap*') ? 'bg-white' : 'bg-slate-300' }}"></span>
                                    <span>Cetak Rekap Bulanan</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    @if ($user->isAdmin())
                        <a href="#" wire:navigate
                            class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200
                            {{ $isUserActive
                                ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20'
                                : 'text-slate-600 hover:bg-blue-50/70 hover:text-blue-700' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors {{ $isUserActive ? 'text-white' : 'text-slate-400 group-hover:text-blue-600' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Manajemen Pengguna</span>
                        </a>
                    @endif
                @else
                    <!-- Menu Mahasiswa & Dosen -->
                    <a href="#" wire:navigate
                        class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200
                        {{ request()->routeIs('peminjaman.*')
                            ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20'
                            : 'text-slate-600 hover:bg-blue-50/70 hover:text-blue-700' }}">
                        <svg class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('peminjaman.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-600' }}"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Jadwal & Peminjaman Lab</span>
                    </a>
                    <a href="#" wire:navigate
                        class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all duration-200
                        {{ request()->routeIs('lapor.*')
                            ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20'
                            : 'text-slate-600 hover:bg-blue-50/70 hover:text-blue-700' }}">
                        <svg class="w-4 h-4 shrink-0 transition-colors {{ request()->routeIs('lapor.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-600' }}"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Lapor Kerusakan PC</span>
                    </a>
                @endif
            </nav>

            <!-- 3. Footer Sidebar: Kartu Profil + Keluar (Fixed di Bawah) -->
            <div class="p-3.5 border-t border-slate-100 bg-slate-50/50 space-y-2 shrink-0">
                <div
                    class="flex items-center justify-between p-2.5 rounded-xl bg-white border border-slate-200/70 shadow-sm">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div
                            class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-slate-800 truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate capitalize">{{ $user->role }}</p>
                        </div>
                    </div>
                    <a href="{{ route('profile') }}" wire:navigate title="Pengaturan Profil"
                        class="p-1.5 rounded-lg transition {{ $isProfileActive ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-blue-600 hover:bg-blue-50' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </a>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-medium text-rose-600 hover:bg-rose-50 transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden pb-16 md:pb-0">
            @if (isset($header))
                <header class="bg-white border-b border-slate-200/80 shrink-0 z-10">
                    <div class="max-w-7xl mx-auto py-3.5 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-7">
                {{ $slot }}
            </main>
        </div>

        <!-- BACKDROP & BOTTOM SHEET SUBMENU (MOBILE ONLY) -->
        <div x-show="mobileSheet !== null" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="mobileSheet = null"
            class="md:hidden fixed inset-0 bottom-16 bg-slate-900/40 backdrop-blur-[1px] z-20" aria-hidden="true">
        </div>

        <div x-show="mobileSheet !== null" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4" role="dialog" aria-modal="true"
            class="md:hidden fixed inset-x-0 bottom-16 bg-white rounded-t-2xl border-t border-slate-200 shadow-2xl z-30 p-4 space-y-3">

            <!-- Handle Bar -->
            <div class="w-10 h-1 bg-slate-200 rounded-full mx-auto"></div>

            <!-- Sheet 1: Submenu Lab & Inventaris -->
            <div x-show="mobileSheet === 'lab'" class="space-y-2">
                <div class="flex items-center justify-between px-1 pb-1 border-b border-slate-100">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Lab & Inventaris</span>
                    <button type="button" @click="mobileSheet = null" aria-label="Tutup menu"
                        class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="grid grid-cols-1 gap-1.5 text-sm">
                    <a href="{{ route('lab.index') }}" wire:navigate @click="mobileSheet = null"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                        {{ request()->routeIs('lab.index') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <span
                            class="w-2 h-2 rounded-full {{ request()->routeIs('lab.index') ? 'bg-white' : 'bg-blue-500' }}"></span>
                        <span>Data Ruangan Lab</span>
                    </a>
                    <a href="{{ route('lab.denah') }}" wire:navigate @click="mobileSheet = null"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                        {{ request()->routeIs('lab.denah') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <span
                            class="w-2 h-2 rounded-full {{ request()->routeIs('lab.denah') ? 'bg-white' : 'bg-blue-500' }}"></span>
                        <span>Denah & Unit PC</span>
                    </a>
                    <a href="{{ route('lab.laporan-kerusakan') }}" wire:navigate @click="mobileSheet = null"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                        {{ request()->routeIs('lab.laporan-kerusakan*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <span
                            class="w-2 h-2 rounded-full {{ request()->routeIs('lab.laporan-kerusakan*') ? 'bg-white' : 'bg-blue-500' }}"></span>
                        <span>Laporan Kerusakan</span>
                    </a>
                </div>
            </div>

            <!-- Sheet 2: Submenu Jadwal & Rekap -->
            <div x-show="mobileSheet === 'jadwal'" class="space-y-2">
                <div class="flex items-center justify-between px-1 pb-1 border-b border-slate-100">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Jadwal & Rekap</span>
                    <button type="button" @click="mobileSheet = null" aria-label="Tutup menu"
                        class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="grid grid-cols-1 gap-1.5 text-sm">
                    <a href="{{ route('jadwal.praktikum') }}" wire:navigate @click="mobileSheet = null"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                        {{ request()->routeIs('jadwal.praktikum*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <span
                            class="w-2 h-2 rounded-full {{ request()->routeIs('jadwal.praktikum*') ? 'bg-white' : 'bg-blue-500' }}"></span>
                        <span>Jadwal & Klaim Praktikum</span>
                    </a>
                    <a href="{{ route('jadwal.absensi') }}" wire:navigate @click="mobileSheet = null"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                        {{ request()->routeIs('jadwal.absensi*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <span
                            class="w-2 h-2 rounded-full {{ request()->routeIs('jadwal.absensi*') ? 'bg-white' : 'bg-blue-500' }}"></span>
                        <span>Absensi Aslab</span>
                    </a>
                    <a href="{{ route('jadwal.klaim-piket') }}" wire:navigate @click="mobileSheet = null"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                        {{ request()->routeIs('jadwal.praktikum*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <span
                            class="w-2 h-2 rounded-full {{ request()->routeIs('jadwal.praktikum*') ? 'bg-white' : 'bg-blue-500' }}"></span>
                        <span>Klaim Piket</span>
                    </a>
                    <a href="{{ route('jadwal.piket') }}" wire:navigate @click="mobileSheet = null"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                        {{ request()->routeIs('jadwal.piket*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <span
                            class="w-2 h-2 rounded-full {{ request()->routeIs('jadwal.piket*') ? 'bg-white' : 'bg-blue-500' }}"></span>
                        <span>Absensi Piket (3 Shift)</span>
                    </a>
                    <a href="#" wire:navigate @click="mobileSheet = null"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                        {{ request()->routeIs('jadwal.rekap*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <span
                            class="w-2 h-2 rounded-full {{ request()->routeIs('jadwal.rekap*') ? 'bg-white' : 'bg-blue-500' }}"></span>
                        <span>Cetak Rekap Bulanan</span>
                    </a>
                </div>
            </div>

            <!-- Sheet 3: Lainnya (Profil, Manajemen Pengguna & Keluar) -->
            <div x-show="mobileSheet === 'more'" class="space-y-3">
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div
                            class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-slate-800 truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate capitalize">{{ $user->role }}</p>
                        </div>
                    </div>
                    <span class="text-[11px] font-bold text-blue-600 px-2 py-0.5 rounded-full bg-blue-50">SILAB
                        LKMM</span>
                </div>

                <div class="grid grid-cols-1 gap-1.5 text-sm">
                    @if ($isStaff && $user->isAdmin())
                        <a href="#" wire:navigate @click="mobileSheet = null"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                            {{ $isUserActive ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Manajemen Pengguna</span>
                        </a>
                    @endif

                    <a href="{{ route('profile') }}" wire:navigate @click="mobileSheet = null"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition
                        {{ $isProfileActive ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Pengaturan Profil</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-rose-600 hover:bg-rose-50 transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- BOTTOM NAVIGATION MOBILE -->
        <nav
            class="md:hidden fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 flex justify-around items-center h-16 z-30 text-[11px] text-slate-500">
            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}" wire:navigate @click="mobileSheet = null"
                class="flex-1 flex flex-col items-center justify-center gap-1 h-full transition {{ $isDashboardActive && !$isLabActive ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <span>Dashboard</span>
            </a>

            @if ($isStaff)
                <!-- 2. Trigger Dropdown Lab & PC -->
                <button type="button" @click="mobileSheet = (mobileSheet === 'lab' ? null : 'lab')"
                    :aria-expanded="mobileSheet === 'lab'"
                    class="flex-1 flex flex-col items-center justify-center gap-1 h-full transition {{ $isLabActive ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}"
                    :class="mobileSheet === 'lab' ? 'text-blue-600 font-semibold bg-blue-50/50' : ''">
                    <div class="relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center gap-0.5">
                        Lab & PC
                        <svg class="w-3 h-3 transition-transform"
                            :class="mobileSheet === 'lab' ? 'rotate-180' : ''" fill="none"
                            stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                        </svg>
                    </span>
                </button>

                <!-- 3. Trigger Dropdown Jadwal & Rekap -->
                <button type="button" @click="mobileSheet = (mobileSheet === 'jadwal' ? null : 'jadwal')"
                    :aria-expanded="mobileSheet === 'jadwal'"
                    class="flex-1 flex flex-col items-center justify-center gap-1 h-full transition {{ $isJadwalActive ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}"
                    :class="mobileSheet === 'jadwal' ? 'text-blue-600 font-semibold bg-blue-50/50' : ''">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="inline-flex items-center gap-0.5">
                        Jadwal
                        <svg class="w-3 h-3 transition-transform"
                            :class="mobileSheet === 'jadwal' ? 'rotate-180' : ''" fill="none"
                            stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                        </svg>
                    </span>
                </button>
            @else
                <!-- Menu Mobile Mahasiswa & Dosen -->
                <a href="#" wire:navigate @click="mobileSheet = null"
                    class="flex-1 flex flex-col items-center justify-center gap-1 h-full transition {{ request()->routeIs('peminjaman.*') ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Peminjaman</span>
                </a>
                <a href="#" wire:navigate @click="mobileSheet = null"
                    class="flex-1 flex flex-col items-center justify-center gap-1 h-full transition {{ request()->routeIs('lapor.*') ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Lapor PC</span>
                </a>
            @endif

            <!-- 4. Trigger Menu Lainnya (Profil, Manajemen Pengguna, Keluar) -->
            <button type="button" @click="mobileSheet = (mobileSheet === 'more' ? null : 'more')"
                :aria-expanded="mobileSheet === 'more'"
                class="flex-1 flex flex-col items-center justify-center gap-1 h-full transition {{ $isMoreActive ? 'text-blue-600 font-semibold' : 'hover:text-blue-600' }}"
                :class="mobileSheet === 'more' ? 'text-blue-600 font-semibold bg-blue-50/50' : ''">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="inline-flex items-center gap-0.5">
                    Akun
                    <svg class="w-3 h-3 transition-transform" :class="mobileSheet === 'more' ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                    </svg>
                </span>
            </button>
        </nav>

    </div>

    @livewireScripts
</body>

</html>
