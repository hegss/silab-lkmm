<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SILAB LKMM') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#f4f6f9] text-slate-800 selection:bg-blue-600 selection:text-white">
    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- PANEL KIRI: BRANDING & INFORMASI SISTEM (Tampil di Desktop) -->
        <div
            class="hidden lg:flex lg:w-[46%] xl:w-[48%] relative overflow-hidden bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-800 text-white p-12 flex-col justify-between">
            <!-- Dekorasi Latar Belakang Halus -->
            <div class="absolute inset-0 opacity-10 pointer-events-none"
                style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;">
            </div>
            <div
                class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-blue-500/30 blur-3xl pointer-events-none">
            </div>
            <div
                class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-indigo-400/20 blur-3xl pointer-events-none">
            </div>

            <!-- Header Brand -->
            <div class="relative z-10 flex items-center gap-3.5">
                <div class="p-2 bg-white/95 rounded-2xl shadow-lg shadow-blue-950/20">
                    <x-application-logo class="w-10 h-10" />
                </div>
                <div>
                    <span class="block text-base font-bold tracking-wide leading-tight">SILAB LKMM</span>
                    <span class="block text-xs text-blue-100/90">Universitas Indraprasta PGRI</span>
                </div>
            </div>

            <!-- Konten Utama Kiri -->
            <div class="relative z-10 max-w-md space-y-6 my-auto">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-medium text-blue-50 backdrop-blur-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Sistem Manajemen Laboratorium Komputer</span>
                </div>

                <h1 class="text-3xl xl:text-4xl font-bold leading-tight tracking-tight">
                    Kelola Inventaris, Denah PC & Jadwal Lab dalam Satu Tempat.
                </h1>

                <p class="text-sm text-blue-100/90 leading-relaxed">
                    Platform terpadu untuk Kepala Lab, Asisten Laboratorium, Dosen, dan Mahasiswa dalam memantau kondisi
                    perangkat serta operasional praktikum.
                </p>

                <!-- Sorotan Fitur -->
                <div class="pt-2 space-y-3 text-xs text-blue-50">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span>Pemantauan status & spesifikasi unit PC per ruangan secara visual</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </div>
                        <span>Pelaporan tiket kerusakan perangkat lengkap dengan bukti foto</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span>Penjadwalan praktikum, absensi aslab, dan rekap piket terstruktur</span>
                    </div>
                </div>
            </div>

            <!-- Footer Kiri -->
            <div
                class="relative z-10 flex items-center justify-between text-xs text-blue-200/80 border-t border-white/10 pt-5">
                <span>&copy; {{ date('Y') }} SILAB LKMM Unindra</span>
                <span>Develop By: Gias Hegy Tamara</span>
            </div>
        </div>

        <!-- PANEL KANAN: FORM AUTENTIKASI -->
        <div class="flex-1 flex flex-col justify-center items-center px-4 py-10 sm:px-8 lg:px-12 bg-[#f4f6f9]">
            <!-- Header Logo Khusus Mobile & Tablet -->
            <div class="lg:hidden flex flex-col items-center mb-6 text-center">
                <a href="/" wire:navigate class="p-2.5 bg-white rounded-2xl shadow-sm border border-slate-200/80">
                    <x-application-logo class="w-14 h-14" />
                </a>
                <span class="mt-3 text-base font-bold tracking-wide text-slate-900">
                    SILAB <span class="text-blue-600">LKMM</span>
                </span>
                <span class="text-xs text-slate-500">Universitas Indraprasta PGRI</span>
            </div>

            <!-- Card Container Form -->
            <div
                class="w-full max-w-md bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/50 p-6 sm:p-8">
                {{ $slot }}
            </div>

            <!-- Footer Mobile -->
            <p class="lg:hidden mt-6 text-center text-[11px] text-slate-400">
                &copy; {{ date('Y') }} SILAB LKMM &bull; Universitas Indraprasta PGRI
            </p>
        </div>

    </div>
</body>

</html>
