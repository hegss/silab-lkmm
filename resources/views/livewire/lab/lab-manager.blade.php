<div class="space-y-6">
    <!-- Toast Notification (Modern & Auto-dismiss) -->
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
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Data Ruangan & Denah PC Interaktif</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola ruangan laboratorium, pantau status unit PC secara visual, dan
                perbarui kondisi perangkat.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" wire:click="$set('showAddLabForm', true)"
                class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition shadow-xs focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Ruangan Lab</span>
            </button>
            @if ($this->activeLab)
                <button type="button" wire:click="openCreatePcForm"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 active:bg-blue-800 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Unit PC</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Tab Pilihan Ruangan Lab -->
    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Pilih ruangan laboratorium">
        @foreach ($this->labs as $lab)
            @php $isSelected = $selectedLabId === $lab->id; @endphp
            <button type="button" role="tab" aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                wire:click="selectLab({{ $lab->id }})"
                class="px-3.5 py-2.5 rounded-xl text-xs font-semibold border transition-all flex items-center gap-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600
                {{ $isSelected
                    ? 'bg-blue-600 text-white border-blue-600 shadow-sm shadow-blue-600/20'
                    : 'bg-white text-slate-700 border-slate-200 hover:bg-blue-50/60 hover:text-blue-700 hover:border-blue-200' }}">
                <svg class="w-4 h-4 shrink-0 {{ $isSelected ? 'text-blue-100' : 'text-slate-400' }}" fill="none"
                    stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                </svg>
                <span>{{ $lab->name }}</span>
                <span
                    class="px-2 py-0.5 rounded-md text-[10px] font-bold tabular-nums {{ $isSelected ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                    {{ $lab->computers_count }} PC
                </span>
            </button>
        @endforeach
    </div>

    @if ($this->activeLab)
        @php
            $computers = $this->activeLab->computers;
            $normalCount = $computers->where('status', 'normal')->count();
            $maintCount = $computers->where('status', 'maintenance')->count();
            $brokenCount = $computers->where('status', 'broken')->count();
        @endphp

        <!-- Ringkasan Kondisi PC di Lab Aktif -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">PC Kondisi Normal</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1 tabular-nums">{{ $normalCount }}</p>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Dalam Maintenance</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1 tabular-nums">{{ $maintCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Unit Rusak</p>
                    <p class="text-2xl font-bold text-rose-600 mt-1 tabular-nums">{{ $brokenCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Area Denah & Panel Detail Unit PC -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <!-- Denah Meja/PC (2 Kolom di Desktop) -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 space-y-4 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3.5 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Denah Meja ({{ $this->activeLab->capacity }}
                            unit)</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Klik unit PC untuk melihat detail
                        </p>
                    </div>
                    <div class="flex items-center gap-3 text-[11px] font-medium text-slate-600">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"
                                aria-hidden="true"></span> Normal</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"
                                aria-hidden="true"></span> Maint</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"
                                aria-hidden="true"></span> Rusak</span>
                    </div>
                </div>

                @if ($computers->isEmpty())
                    <div class="py-14 text-center">
                        <div class="inline-flex flex-col items-center gap-2 text-slate-400">
                            <svg class="w-9 h-9 text-slate-300" fill="none" stroke="currentColor"
                                stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                            </svg>
                            <p class="text-xs text-slate-500">
                                Belum ada unit PC terdaftar di ruangan ini. Klik <strong class="text-slate-700">Tambah
                                    Unit PC</strong> untuk mengisi denah.
                            </p>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-3">
                        @foreach ($computers as $pc)
                            @php
                                $isPicked = $selectedComputerId === $pc->id;
                                $cardClass = match ($pc->status) {
                                    'normal'
                                        => 'bg-emerald-50/70 border-emerald-200/80 text-emerald-950 hover:border-emerald-400 hover:bg-emerald-50',
                                    'maintenance'
                                        => 'bg-amber-50/70 border-amber-200/80 text-amber-950 hover:border-amber-400 hover:bg-amber-50',
                                    'broken'
                                        => 'bg-rose-50/70 border-rose-200/80 text-rose-950 hover:border-rose-400 hover:bg-rose-50',
                                    default => 'bg-slate-50 border-slate-200 text-slate-800',
                                };
                                $dotClass = match ($pc->status) {
                                    'normal' => 'bg-emerald-500',
                                    'maintenance' => 'bg-amber-400',
                                    'broken' => 'bg-rose-500',
                                    default => 'bg-slate-400',
                                };
                                $iconColor = match ($pc->status) {
                                    'normal' => 'text-emerald-600',
                                    'maintenance' => 'text-amber-600',
                                    'broken' => 'text-rose-600',
                                    default => 'text-slate-500',
                                };
                            @endphp
                            <button type="button" wire:click="selectComputer({{ $pc->id }})"
                                aria-label="Pilih Meja {{ $pc->seat_number }}, kode {{ $pc->pc_code }}, status {{ $pc->status }}"
                                aria-pressed="{{ $isPicked ? 'true' : 'false' }}"
                                class="p-3 rounded-xl border text-left transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 {{ $cardClass }} {{ $isPicked ? 'ring-2 ring-blue-600 ring-offset-2 border-blue-400 shadow-sm' : '' }}">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold">
                                        <svg class="w-3.5 h-3.5 {{ $iconColor }} shrink-0" fill="none"
                                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                                            aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25" />
                                        </svg>
                                        <span>Meja {{ $pc->seat_number }}</span>
                                    </span>
                                    <span class="w-2 h-2 rounded-full {{ $dotClass }} shrink-0"
                                        aria-hidden="true"></span>
                                </div>
                                <p class="text-[11px] font-mono opacity-80 mt-1.5 truncate">{{ $pc->pc_code }}</p>
                                <p class="text-[10px] uppercase font-semibold tracking-wider opacity-75 mt-1">
                                    {{ $pc->status }}</p>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Panel Detail Unit PC Terpilih -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                @if ($this->selectedComputer)
                    @php $sc = $this->selectedComputer; @endphp
                    <div class="space-y-4">
                        <div class="flex items-start justify-between gap-2 border-b border-slate-100 pb-3.5">
                            <div>
                                <span
                                    class="inline-flex px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-mono font-semibold">
                                    {{ $sc->pc_code }}
                                </span>
                                <h3 class="text-base font-bold text-slate-900 mt-1.5">Unit Meja
                                    {{ $sc->seat_number }}</h3>
                                <p class="text-xs text-slate-500">{{ $sc->lab->name }}</p>
                            </div>
                            <button type="button" wire:click="$set('selectedComputerId', null)"
                                aria-label="Tutup panel detail unit PC"
                                class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Tutup</span>
                            </button>
                        </div>

                        <dl class="space-y-2.5 text-xs">
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">Prosesor</dt>
                                <dd class="font-medium text-slate-800 text-right">{{ $sc->processor ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">RAM</dt>
                                <dd class="font-medium text-slate-800 text-right">{{ $sc->ram ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">Penyimpanan</dt>
                                <dd class="font-medium text-slate-800 text-right">{{ $sc->storage ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">GPU</dt>
                                <dd class="font-medium text-slate-800 text-right">{{ $sc->gpu ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-500">Sistem Operasi</dt>
                                <dd class="font-medium text-slate-800 text-right">{{ $sc->os ?? '-' }}</dd>
                            </div>
                            @if ($sc->notes)
                                <div class="pt-1">
                                    <dt class="text-slate-500 mb-1">Catatan</dt>
                                    <dd
                                        class="text-slate-700 bg-slate-50 border border-slate-100 rounded-lg p-2.5 leading-relaxed">
                                        {{ $sc->notes }}
                                    </dd>
                                </div>
                            @endif
                        </dl>

                        <!-- Tombol Edit Seluruh Data PC -->
                        <button type="button" wire:click="openEditPcForm({{ $sc->id }})"
                            class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200/80 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                            </svg>
                            <span>Edit Data & Spesifikasi PC</span>
                        </button>

                        <div class="pt-3.5 border-t border-slate-100 space-y-2.5">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ubah Status
                                Cepat</p>
                            <div class="grid grid-cols-3 gap-1.5 text-xs">
                                <button type="button"
                                    wire:click="updateComputerStatus({{ $sc->id }}, 'normal')"
                                    class="inline-flex items-center justify-center gap-1 py-2 px-2 rounded-xl font-semibold border transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600
                    {{ $sc->status === 'normal' ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-200' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor"
                                        stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>Normal</span>
                                </button>
                                <button type="button"
                                    wire:click="updateComputerStatus({{ $sc->id }}, 'maintenance')"
                                    class="inline-flex items-center justify-center gap-1 py-2 px-2 rounded-xl font-semibold border transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500
                    {{ $sc->status === 'maintenance' ? 'bg-amber-500 text-white border-amber-500 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63" />
                                    </svg>
                                    <span>Maint</span>
                                </button>
                                <button type="button"
                                    wire:click="updateComputerStatus({{ $sc->id }}, 'broken')"
                                    class="inline-flex items-center justify-center gap-1 py-2 px-2 rounded-xl font-semibold border transition focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600
                    {{ $sc->status === 'broken' ? 'bg-rose-600 text-white border-rose-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                    <span>Rusak</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="py-12 text-center space-y-2">
                        <div
                            class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zM12 2.25V4.5m5.834.166l-1.591 1.591M20.25 10.5H18M7.757 14.743l-1.59 1.59M6 10.5H3.75m4.007-4.243l-1.59-1.59" />
                            </svg>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed max-w-[220px] mx-auto">
                            Pilih salah satu unit PC pada denah di sebelah kiri untuk melihat spesifikasi dan mengubah
                            statusnya.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Modal Tambah Ruangan Lab -->
    @if ($showAddLabForm)
        <template x-teleport="body">
            <div x-data @keydown.escape.window="$wire.set('showAddLabForm', false)" role="dialog" aria-modal="true"
                aria-labelledby="modal-add-lab-title"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl border border-slate-200 max-w-2xl w-full shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                </svg>
                            </div>
                            <div>
                                <h2 id="modal-add-lab-title" class="text-sm font-bold text-slate-900">Tambah Ruangan
                                    Laboratorium Baru</h2>
                                <p class="text-[11px] text-slate-500">Isi detail kode, nama, lokasi, dan kapasitas
                                    ruangan
                                    lab.</p>
                            </div>
                        </div>
                        <button type="button" wire:click="$set('showAddLabForm', false)"
                            aria-label="Tutup modal tambah ruangan lab"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="saveLab" class="p-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label for="add-lab-code" class="block font-medium text-slate-700 mb-1.5">
                                    Kode Lab <span class="text-rose-500">*</span>
                                </label>
                                <input id="add-lab-code" type="text" wire:model="lab_code" placeholder="LAB-03"
                                    class="w-full rounded-xl border-slate-200 uppercase font-mono focus:border-blue-600 focus:ring-blue-600">
                                @error('lab_code')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="add-lab-capacity" class="block font-medium text-slate-700 mb-1.5">
                                    Kapasitas Meja/PC <span class="text-rose-500">*</span>
                                </label>
                                <input id="add-lab-capacity" type="number" min="1" max="300"
                                    wire:model="capacity"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('capacity')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="add-lab-name" class="block font-medium text-slate-700 mb-1.5">
                                    Nama Laboratorium <span class="text-rose-500">*</span>
                                </label>
                                <input id="add-lab-name" type="text" wire:model="lab_name"
                                    placeholder="Lab Rekayasa Perangkat Lunak"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('lab_name')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="add-lab-location" class="block font-medium text-slate-700 mb-1.5">
                                    Lokasi Ruangan <span class="text-rose-500">*</span>
                                </label>
                                <input id="add-lab-location" type="text" wire:model="room_location"
                                    placeholder="Gedung B Lantai 2"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('room_location')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="add-lab-status" class="block font-medium text-slate-700 mb-1.5">
                                    Status Ruangan <span class="text-rose-500">*</span>
                                </label>
                                <select id="add-lab-status" wire:model="lab_status"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                    <option value="active">Aktif</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="closed">Ditutup</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                            <button type="button" wire:click="$set('showAddLabForm', false)"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Batal</span>
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-60 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                <svg wire:loading.remove wire:target="saveLab" class="w-4 h-4" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <svg wire:loading wire:target="saveLab" class="w-4 h-4 animate-spin" fill="none"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span>Simpan Lab</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    @endif

    <!-- Modal Tambah / Edit Unit PC -->
    @if ($showAddPcForm && $this->activeLab)
        <template x-teleport="body">
            <div x-data @keydown.escape.window="$wire.cancelPcForm()" role="dialog" aria-modal="true"
                aria-labelledby="modal-pc-title"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl border border-slate-200 max-w-2xl w-full shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25" />
                                </svg>
                            </div>
                            <div>
                                <h2 id="modal-pc-title" class="text-sm font-bold text-slate-900">
                                    {{ $editingComputerId ? 'Edit Data Unit PC' : 'Tambah Unit PC' }} :
                                    {{ $this->activeLab->name }}
                                </h2>
                                <p class="text-[11px] text-slate-500">Perbarui nomor meja, kode PC, spesifikasi
                                    perangkat,
                                    dan catatan unit.</p>
                            </div>
                        </div>
                        <button type="button" wire:click="cancelPcForm" aria-label="Tutup modal unit PC"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="saveComputer" class="p-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label for="pc-seat-number" class="block font-medium text-slate-700 mb-1.5">
                                    Nomor Meja <span class="text-rose-500">*</span>
                                </label>
                                <input id="pc-seat-number" type="number" min="1" wire:model="seat_number"
                                    placeholder="1"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('seat_number')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="pc-code" class="block font-medium text-slate-700 mb-1.5">
                                    Kode Unit PC <span class="text-rose-500">*</span>
                                </label>
                                <input id="pc-code" type="text" wire:model="pc_code" placeholder="LAB01-PC01"
                                    class="w-full rounded-xl border-slate-200 uppercase font-mono focus:border-blue-600 focus:ring-blue-600">
                                @error('pc_code')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="pc-processor"
                                    class="block font-medium text-slate-700 mb-1.5">Prosesor</label>
                                <input id="pc-processor" type="text" wire:model="processor"
                                    placeholder="Intel Core i5-12400"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <div>
                                <label for="pc-gpu" class="block font-medium text-slate-700 mb-1.5">GPU /
                                    VGA</label>
                                <input id="pc-gpu" type="text" wire:model="gpu"
                                    placeholder="NVIDIA RTX 3060 / Integrated"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <div>
                                <label for="pc-ram" class="block font-medium text-slate-700 mb-1.5">RAM</label>
                                <input id="pc-ram" type="text" wire:model="ram" placeholder="16GB DDR4"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <div>
                                <label for="pc-storage"
                                    class="block font-medium text-slate-700 mb-1.5">Penyimpanan</label>
                                <input id="pc-storage" type="text" wire:model="storage" placeholder="512GB SSD"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <div>
                                <label for="pc-os" class="block font-medium text-slate-700 mb-1.5">Sistem
                                    Operasi</label>
                                <input id="pc-os" type="text" wire:model="os" placeholder="Windows 11 Pro"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <div>
                                <label for="pc-status" class="block font-medium text-slate-700 mb-1.5">Status
                                    Unit</label>
                                <select id="pc-status" wire:model="pc_status"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                    <option value="normal">Normal</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="broken">Rusak (Broken)</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="pc-notes" class="block font-medium text-slate-700 mb-1.5">Catatan
                                    Tambahan</label>
                                <textarea id="pc-notes" rows="2" wire:model="notes"
                                    placeholder="Misal: Kabel LAN baru diganti, software Android Studio terpasang..."
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600"></textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                            <button type="button" wire:click="cancelPcForm"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Batal</span>
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-60 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                <svg wire:loading.remove wire:target="saveComputer" class="w-4 h-4" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <svg wire:loading wire:target="saveComputer" class="w-4 h-4 animate-spin"
                                    fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span>{{ $editingComputerId ? 'Simpan Perubahan' : 'Simpan PC' }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    @endif
</div>
