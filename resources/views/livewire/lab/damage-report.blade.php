<div class="space-y-6">
    <!-- Toast Notification -->
    @if (session()->has('message'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4500)" x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-4"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0"
            x-transition:leave-end="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-4" role="status"
            aria-live="polite"
            class="fixed top-5 right-5 z-50 w-full max-w-sm bg-white rounded-xl border border-slate-200 shadow-lg shadow-slate-900/10 p-4 flex items-start gap-3">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0 pt-0.5">
                <p class="text-xs font-semibold text-slate-800">Berhasil</p>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ session('message') }}</p>
            </div>
            <button type="button" @click="show = false" aria-label="Tutup notifikasi"
                class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Laporan Kerusakan PC</h1>
            <p class="text-xs text-slate-500 mt-1">Pantau tiket keluhan perangkat laboratorium, proses perbaikan, dan
                riwayat penanganan.</p>
        </div>
        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 active:bg-blue-800 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Buat Laporan Kerusakan</span>
        </button>
    </div>

    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Tiket</p>
                <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $this->summary['total'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menunggu (Pending)</p>
                <p class="text-2xl font-bold text-amber-600 mt-1 tabular-nums">{{ $this->summary['pending'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Sedang Ditangani</p>
                <p class="text-2xl font-bold text-blue-600 mt-1 tabular-nums">{{ $this->summary['in_progress'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Selesai Diperbaiki</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1 tabular-nums">{{ $this->summary['resolved'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Laporan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
        <!-- Toolbar Pencarian & Filter -->
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="relative w-full sm:w-80">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" wire:model.live.debounce.500ms="search"
                    aria-label="Cari nomor tiket, kode PC, atau keluhan"
                    placeholder="Cari nomor tiket, kode PC, atau keluhan..."
                    class="w-full pl-9 pr-3.5 py-2 rounded-xl border-slate-200 text-xs text-slate-700 placeholder:text-slate-400 focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select wire:model.live="categoryFilter" aria-label="Filter kategori kerusakan"
                    class="w-full sm:w-40 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Kategori</option>
                    <option value="hardware">Hardware</option>
                    <option value="software">Software</option>
                    <option value="network">Jaringan</option>
                    <option value="peripheral">Peripheral</option>
                </select>

                <select wire:model.live="statusFilter" aria-label="Filter status laporan"
                    class="w-full sm:w-44 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">Ditangani</option>
                    <option value="resolved">Selesai</option>
                    <option value="unrepairable">Tidak Bisa Diperbaiki</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr
                        class="bg-slate-50/80 border-b border-slate-200/70 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <th class="py-3.5 px-4">Tiket</th>
                        <th class="py-3.5 px-4">Unit PC & Lokasi</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Keluhan</th>
                        <th class="py-3.5 px-4">Pelapor</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($this->reports as $report)
                        @php
                            $statusBadge = match ($report->status) {
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                'in_progress' => 'bg-blue-50 text-blue-700 border-blue-200/80',
                                'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                'unrepairable' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                            $statusDot = match ($report->status) {
                                'pending' => 'bg-amber-500',
                                'in_progress' => 'bg-blue-500',
                                'resolved' => 'bg-emerald-500',
                                'unrepairable' => 'bg-rose-500',
                                default => 'bg-slate-400',
                            };
                            $statusLabel = match ($report->status) {
                                'pending' => 'Pending',
                                'in_progress' => 'Ditangani',
                                'resolved' => 'Selesai',
                                'unrepairable' => 'Rusak Permanen',
                                default => $report->status,
                            };
                            $categoryLabel = match ($report->category) {
                                'hardware' => 'Hardware',
                                'software' => 'Software',
                                'network' => 'Jaringan',
                                'peripheral' => 'Peripheral',
                                default => $report->category,
                            };
                        @endphp
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span
                                    class="inline-flex px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono font-semibold text-[11px]">
                                    {{ $report->ticket_number }}
                                </span>
                                <p class="text-[11px] text-slate-400 mt-1">
                                    {{ $report->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <p class="font-semibold text-slate-800">
                                    {{ $report->computer?->pc_code ?? '-' }}
                                    <span class="text-slate-400 font-normal">
                                        (Meja {{ $report->computer?->seat_number }})</span>
                                </p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $report->computer?->lab?->name ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span
                                    class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium text-[11px]">
                                    {{ $categoryLabel }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="text-slate-700 line-clamp-2 max-w-xs">{{ $report->description }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <p class="font-medium text-slate-700">{{ $report->reporter?->name ?? 'Anonim' }}</p>
                                @if ($report->handler)
                                    <p class="text-[11px] text-slate-400 mt-0.5">Oleh: {{ $report->handler->name }}
                                    </p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $statusBadge }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}"
                                        aria-hidden="true"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <button type="button" wire:click="openDetailModal({{ $report->id }})"
                                    aria-label="Lihat dan tangani tiket {{ $report->ticket_number }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Detail / Tangani</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center">
                                <div class="inline-flex flex-col items-center gap-2 text-slate-400">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-xs font-medium text-slate-500">Belum ada laporan kerusakan yang
                                        sesuai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->reports->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $this->reports->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Buat Laporan Kerusakan -->
    @if ($showCreateModal)
        <template x-teleport="body">
            <div x-data @keydown.escape.window="$wire.closeCreateModal()" role="dialog" aria-modal="true"
                aria-labelledby="modal-create-report-title"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl border border-slate-200 max-w-xl w-full shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div>
                                <h2 id="modal-create-report-title" class="text-sm font-bold text-slate-900">Buat
                                    Laporan Kerusakan PC</h2>
                                <p class="text-[11px] text-slate-500">Pilih ruangan lab, unit PC, dan jelaskan kendala
                                    yang ditemukan.</p>
                            </div>
                        </div>
                        <button type="button" wire:click="closeCreateModal" aria-label="Tutup modal buat laporan"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="saveReport" class="p-5 space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="report-lab" class="block font-medium text-slate-700 mb-1.5">
                                    Ruangan Lab <span class="text-rose-500">*</span>
                                </label>
                                <select id="report-lab" wire:model.live="selectedLabId"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                    <option value="">Pilih Ruangan Lab</option>
                                    @foreach ($this->labs as $lab)
                                        <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="report-computer" class="block font-medium text-slate-700 mb-1.5">
                                    Unit PC <span class="text-rose-500">*</span>
                                </label>
                                <select id="report-computer" wire:model="computer_id" @disabled(!$selectedLabId)
                                    class="w-full rounded-xl border-slate-200 disabled:bg-slate-50 disabled:text-slate-400 focus:border-blue-600 focus:ring-blue-600">
                                    <option value="">Pilih Unit PC</option>
                                    @foreach ($this->computersInSelectedLab as $pc)
                                        <option value="{{ $pc->id }}">Meja #{{ $pc->seat_number }}
                                            ({{ $pc->pc_code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('computer_id')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="report-category" class="block font-medium text-slate-700 mb-1.5">
                                Kategori Kerusakan <span class="text-rose-500">*</span>
                            </label>
                            <select id="report-category" wire:model="category"
                                class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                <option value="hardware">Hardware (CPU, RAM, Monitor, PSU)</option>
                                <option value="software">Software (OS, Aplikasi Praktikum, Driver)</option>
                                <option value="network">Jaringan (LAN, Internet, IP)</option>
                                <option value="peripheral">Peripheral (Keyboard, Mouse, Kabel)</option>
                            </select>
                            @error('category')
                                <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="report-description" class="block font-medium text-slate-700 mb-1.5">
                                Deskripsi Keluhan <span class="text-rose-500">*</span>
                            </label>
                            <textarea id="report-description" rows="3" wire:model="description"
                                placeholder="Jelaskan gejala kerusakan secara detail..."
                                class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600"></textarea>
                            @error('description')
                                <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="report-photo" class="block font-medium text-slate-700 mb-1.5">
                                Foto Bukti (Opsional, Maks. 2MB)
                            </label>
                            <input id="report-photo" type="file" accept="image/*" wire:model="photo"
                                class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @error('photo')
                                <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                            <button type="button" wire:click="closeCreateModal"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Batal</span>
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-60 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                <svg wire:loading.remove wire:target="saveReport" class="w-4 h-4" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                </svg>
                                <svg wire:loading wire:target="saveReport" class="w-4 h-4 animate-spin"
                                    fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span>Kirim Laporan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    @endif

    <!-- Modal Detail & Penanganan Laporan -->
    @if ($this->selectedReport)
        @php $sr = $this->selectedReport; @endphp
        <template x-teleport="body">
            <div x-data @keydown.escape.window="$wire.closeDetailModal()" role="dialog" aria-modal="true"
                aria-labelledby="modal-detail-report-title"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl border border-slate-200 max-w-2xl w-full shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <span
                                class="inline-flex px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-mono font-semibold text-[11px]">
                                {{ $sr->ticket_number }}
                            </span>
                            <h2 id="modal-detail-report-title" class="text-sm font-bold text-slate-900 mt-1">
                                Detail & Penanganan Kerusakan
                            </h2>
                        </div>
                        <button type="button" wire:click="closeDetailModal" aria-label="Tutup modal detail laporan"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-5 text-xs">
                        <!-- Ringkasan Info -->
                        <div
                            class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                            <div>
                                <p class="text-[11px] text-slate-400">Unit PC</p>
                                <p class="font-semibold text-slate-800 mt-0.5">{{ $sr->computer?->pc_code }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400">Ruangan</p>
                                <p class="font-semibold text-slate-800 mt-0.5">{{ $sr->computer?->lab?->name }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400">Pelapor</p>
                                <p class="font-semibold text-slate-800 mt-0.5">{{ $sr->reporter?->name ?? 'Anonim' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400">Waktu Lapor</p>
                                <p class="font-semibold text-slate-800 mt-0.5">
                                    {{ $sr->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-700 mb-1">Keluhan:</p>
                            <p
                                class="text-slate-600 leading-relaxed bg-white border border-slate-200/80 rounded-xl p-3">
                                {{ $sr->description }}</p>
                        </div>

                        @if ($sr->photo_path)
                            <div>
                                <p class="font-semibold text-slate-700 mb-1.5">Foto Bukti:</p>
                                <img src="{{ Storage::disk('supabase')->url($sr->photo_path) }}"
                                    alt="Bukti Kerusakan {{ $sr->ticket_number }}"
                                    class="max-h-56 rounded-xl border border-slate-200 object-cover">
                            </div>
                        @endif

                        <!-- Form Update Penanganan -->
                        <form wire:submit="updateReport" class="pt-4 border-t border-slate-100 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="handle-status" class="block font-medium text-slate-700 mb-1.5">Status
                                        Penanganan</label>
                                    <select id="handle-status" wire:model="handleStatus"
                                        class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                        <option value="pending">Pending</option>
                                        <option value="in_progress">Sedang Ditangani (In Progress)</option>
                                        <option value="resolved">Selesai Diperbaiki (Resolved)</option>
                                        <option value="unrepairable">Tidak Bisa Diperbaiki</option>
                                    </select>
                                </div>

                                <div class="flex items-end pb-2">
                                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                        <input type="checkbox" wire:model="syncComputerStatus"
                                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                                        <span class="text-slate-700 font-medium">Sinkronkan status unit PC di
                                            denah</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label for="resolution-notes" class="block font-medium text-slate-700 mb-1.5">Catatan
                                    Perbaikan / Tindakan</label>
                                <textarea id="resolution-notes" rows="2" wire:model="resolution_notes"
                                    placeholder="Misal: Kabel LAN diganti baru, atau SSD perlu pengajuan pengadaan..."
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600"></textarea>
                            </div>

                            <div class="flex items-center justify-end gap-2.5 pt-2">
                                <button type="button" wire:click="closeDetailModal"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    <span>Tutup</span>
                                </button>
                                <button type="submit" wire:loading.attr="disabled"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-60 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                    <svg wire:loading.remove wire:target="updateReport" class="w-4 h-4"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>Simpan Penanganan</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </template>
    @endif
</div>
