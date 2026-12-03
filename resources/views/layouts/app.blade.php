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
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- SIDEBAR DESKTOP (Navy Blue Theme) -->
        <aside class="hidden md:flex md:flex-col md:w-64 bg-slate-900 text-slate-100 shrink-0">
            <div class="h-16 flex items-center px-6 border-b border-slate-800">
                <span class="text-xl font-bold tracking-tight text-white">
                    SI<span class="text-sky-400">LAB</span>
                </span>
                <span class="ml-2 text-xs px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-300 uppercase font-semibold">
                    {{ auth()->user()->role }}
                </span>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <!-- Menu Umum Semua Role -->
                <a href="{{ route('dashboard') }}" wire:navigate
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-sky-500/20 text-sky-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                <!-- Menu Khusus Admin & Asisten -->
                @if (auth()->user()->isAdmin() || auth()->user()->isAssistant())
                    <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        Operasional Lab
                    </div>
                    <a href="#"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        Inventaris & Denah PC
                    </a>
                    <a href="#"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        Laporan Kerusakan
                    </a>
                    <a href="#"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        Jadwal & Klaim Shift
                    </a>
                    <a href="#"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        Rekap Aslab & Piket
                    </a>
                @endif

                <!-- Menu Khusus Mahasiswa / Dosen -->
                @if (auth()->user()->role === 'mahasiswa' || auth()->user()->role === 'dosen')
                    <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        Layanan Lab
                    </div>
                    <a href="#"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        Jadwal Ruangan
                    </a>
                    <a href="#"
                        class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        Lapor PC Rusak
                    </a>
                @endif
            </nav>

            <!-- Profil & Logout di Bawah Sidebar -->
            <div class="p-4 border-t border-slate-800">
                <div class="flex items-center justify-between">
                    <div class="truncate">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">
                            {{ auth()->user()->identity_number ?? auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('profile') }}" wire:navigate
                        class="text-xs text-sky-400 hover:underline ml-2">Profil</a>
                </div>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex flex-col min-w-0 pb-16 md:pb-0">
            <!-- Top Header -->
            @if (isset($header))
                <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Isi Halaman -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>

        <!-- BOTTOM NAVIGATION MOBILE -->
        <nav
            class="md:hidden fixed bottom-0 inset-x-0 bg-slate-900 border-t border-slate-800 flex justify-around items-center h-16 z-20 text-xs text-slate-300">
            <a href="{{ route('dashboard') }}" wire:navigate
                class="flex flex-col items-center {{ request()->routeIs('dashboard') ? 'text-sky-400' : '' }}">
                <span>Home</span>
            </a>
            <a href="#" class="flex flex-col items-center">
                <span>Lab & PC</span>
            </a>
            <a href="#" class="flex flex-col items-center">
                <span>Jadwal</span>
            </a>
            <a href="{{ route('profile') }}" wire:navigate
                class="flex flex-col items-center {{ request()->routeIs('profile') ? 'text-sky-400' : '' }}">
                <span>Profil</span>
            </a>
        </nav>

    </div>
</body>

</html>
