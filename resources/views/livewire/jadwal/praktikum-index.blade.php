<div class="space-y-6">
    <!-- Toast Notification -->
    @if (session()->has('message') || session()->has('error'))
        @php $isError = session()->has('error'); @endphp
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4500)" x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-4"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0"
            x-transition:leave-end="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-4" role="status"
            aria-live="polite"
            class="fixed top-5 right-5 z-50 w-full max-w-sm bg-white rounded-xl border border-slate-200 shadow-lg shadow-slate-900/10 p-4 flex items-start gap-3">
            <div
                class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isError ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                @if ($isError)
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @endif
            </div>
            <div class="flex-1 min-w-0 pt-0.5">
                <p class="text-xs font-semibold text-slate-800">{{ $isError ? 'Perhatian' : 'Berhasil' }}</p>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ session('error') ?? session('message') }}
                </p>
            </div>
            <button type="button" @click="show = false" aria-label="Tutup notifikasi"
                class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Jadwal & Klaim Praktikum</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola jadwal reguler maupun booking pengganti lab, serta klaim
                penugasan asisten.</p>
        </div>

        @if (auth()->user()?->isAdmin())
            <button type="button" wire:click="openCreateModal"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 active:bg-blue-800 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Jadwal</span>
            </button>
        @endif
    </div>

    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Jadwal Disetujui</p>
                <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $this->summary['total'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Terisi Aslab</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1 tabular-nums">{{ $this->summary['claimed'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Belum Diklaim</p>
                <p class="text-2xl font-bold text-amber-600 mt-1 tabular-nums">{{ $this->summary['unclaimed'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Klaim Saya</p>
                <p class="text-2xl font-bold text-indigo-600 mt-1 tabular-nums">{{ $this->summary['my_claims'] }} <span
                        class="text-xs font-normal text-slate-400">jadwal</span></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Tabel Jadwal -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
        <div class="p-4 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="relative w-full lg:w-80">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" wire:model.live.debounce.400ms="search"
                    aria-label="Cari matkul, kode kelas, dosen, atau semester"
                    placeholder="Cari matkul, kode kelas, atau dosen..."
                    class="w-full pl-9 pr-3.5 py-2 rounded-xl border-slate-200 text-xs text-slate-700 placeholder:text-slate-400 focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select wire:model.live="labFilter" aria-label="Filter ruangan lab"
                    class="w-full sm:w-40 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Ruangan</option>
                    @foreach ($this->labs as $lab)
                        <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="dayFilter" aria-label="Filter hari"
                    class="w-full sm:w-36 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Hari</option>
                    @foreach ($days as $num => $name)
                        <option value="{{ $num }}">{{ $name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="typeFilter" aria-label="Filter tipe jadwal"
                    class="w-full sm:w-36 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Tipe</option>
                    <option value="regular">Reguler</option>
                    <option value="booking">Booking / Pengganti</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr
                        class="bg-slate-50/80 border-b border-slate-200/70 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <th class="py-3.5 px-4">Waktu & Tipe</th>
                        <th class="py-3.5 px-4">Ruangan</th>
                        <th class="py-3.5 px-4">Mata Kuliah & Kelas</th>
                        <th class="py-3.5 px-4">Dosen / Peminjam</th>
                        <th class="py-3.5 px-4">Asisten Bertugas</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($this->schedules as $item)
                        @php
                            $currentUserId = auth()->id();
                            $isClaimedByMe = $item->assistantSchedules->contains('assistant_id', $currentUserId);
                            $claimedCount = $item->assistantSchedules->count();
                            $isFull = $claimedCount >= $item->assistant_quota;

                            $statusClass = match ($item->status) {
                                'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                'rejected' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                            $statusText = match ($item->status) {
                                'approved' => 'Disetujui',
                                'pending' => 'Pending',
                                'rejected' => 'Ditolak',
                                default => $item->status,
                            };
                        @endphp
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-semibold text-slate-800">{{ $item->day_name }}</span>
                                    @if ($item->type === 'booking')
                                        <span
                                            class="px-1.5 py-0.5 rounded bg-purple-50 text-purple-700 font-semibold text-[10px]">
                                            Booking
                                        </span>
                                    @else
                                        <span
                                            class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-medium text-[10px]">
                                            Reguler
                                        </span>
                                    @endif
                                </div>
                                @if ($item->type === 'booking' && $item->spesific_date)
                                    <p class="text-[11px] text-purple-700 font-medium mt-0.5">
                                        {{ $item->spesific_date->format('d M Y') }}</p>
                                @endif
                                <p class="text-[11px] text-slate-500 font-mono mt-0.5">
                                    {{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span
                                    class="inline-flex px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                    {{ $item->lab?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-slate-800">{{ $item->course_name }}</p>
                                <div class="flex items-center gap-1.5 mt-1">
                                    <span
                                        class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-mono font-semibold text-[11px]">
                                        {{ $item->class_code }}
                                    </span>
                                    <span class="text-[11px] text-slate-400">&bull; {{ $item->semester }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">
                                {{ $item->lecturer_name }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @forelse($item->assistantSchedules as $as)
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-medium border
                                            {{ $as->assistant_id === $currentUserId ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }}">
                                            <span>{{ $as->assistant->name ?? 'Aslab' }}</span>
                                            @if (auth()->user()?->isAdmin())
                                                <button type="button"
                                                    wire:click="removeAssistant({{ $as->id }})"
                                                    title="Keluarkan asisten"
                                                    class="ml-0.5 text-slate-400 hover:text-rose-600">&times;</button>
                                            @endif
                                        </span>
                                    @empty
                                        <span class="text-[11px] text-amber-600 font-medium italic">Belum ada
                                            aslab</span>
                                    @endforelse
                                    <span
                                        class="text-[11px] text-slate-400">({{ $claimedCount }}/{{ $item->assistant_quota }})</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span
                                    class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    @if ($item->status === 'approved')
                                        @if ($isClaimedByMe)
                                            <button type="button" wire:click="cancelClaim({{ $item->id }})"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                <span>Batal</span>
                                            </button>
                                        @elseif(!$isFull)
                                            <button type="button" wire:click="claimSchedule({{ $item->id }})"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-white bg-blue-600 hover:bg-blue-700 transition shadow-xs">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    stroke-width="2.2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M4.5 12.75l6 6 9-13.5" />
                                                </svg>
                                                <span>Klaim</span>
                                            </button>
                                        @else
                                            <span
                                                class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-400 font-medium text-[11px]">Penuh</span>
                                        @endif
                                    @endif

                                    @if (auth()->user()?->isAdmin())
                                        @if ($item->status === 'pending')
                                            <button type="button"
                                                wire:click="updateScheduleStatus({{ $item->id }}, 'approved')"
                                                title="Setujui Jadwal"
                                                class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    stroke-width="2.2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M4.5 12.75l6 6 9-13.5" />
                                                </svg>
                                            </button>
                                        @endif
                                        <button type="button" wire:click="openEditModal({{ $item->id }})"
                                            aria-label="Edit jadwal"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-blue-700 hover:bg-blue-50 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                            </svg>
                                        </button>
                                        <button type="button"
                                            wire:click="$set('confirmingDeleteId', {{ $item->id }})"
                                            aria-label="Hapus jadwal"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-rose-700 hover:bg-rose-50 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-xs font-medium text-slate-500">
                                Belum ada data jadwal praktikum yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->schedules->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $this->schedules->links('vendor.livewire.compact-tailwind') }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah / Edit Jadwal -->
    @if ($showScheduleModal)
        <template x-teleport="body">
            <div x-data @keydown.escape.window="$wire.closeScheduleModal()" role="dialog" aria-modal="true"
                aria-labelledby="modal-schedule-title"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl border border-slate-200 max-w-2xl w-full shadow-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 id="modal-schedule-title" class="text-sm font-bold text-slate-900">
                            {{ $editingScheduleId ? 'Edit Jadwal Praktikum' : 'Tambah Jadwal Praktikum' }}
                        </h2>
                        <button type="button" wire:click="closeScheduleModal" aria-label="Tutup modal"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="saveSchedule" class="p-5 space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="sched-lab" class="block font-medium text-slate-700 mb-1.5">Ruangan Lab
                                    <span class="text-rose-500">*</span></label>
                                <select id="sched-lab" wire:model="lab_id"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                    <option value="">-- Pilih Ruangan --</option>
                                    @foreach ($this->labs as $lab)
                                        <option value="{{ $lab->id }}">{{ $lab->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lab_id')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="sched-type" class="block font-medium text-slate-700 mb-1.5">Jenis Jadwal
                                    <span class="text-rose-500">*</span></label>
                                <select id="sched-type" wire:model.live="type"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                    <option value="regular">Reguler (Mingguan)</option>
                                    <option value="booking">Booking (Tanggal Tertentu / Pengganti)</option>
                                </select>
                            </div>

                            @if ($type === 'regular')
                                <div>
                                    <label for="sched-day" class="block font-medium text-slate-700 mb-1.5">Hari
                                        Praktikum
                                        <span class="text-rose-500">*</span></label>
                                    <select id="sched-day" wire:model="day_of_week"
                                        class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                        @foreach ($days as $num => $name)
                                            <option value="{{ $num }}">{{ $name }}</option>
                                        @endforeach
                                    </select>
                                    @error('day_of_week')
                                        <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @else
                                <div>
                                    <label for="sched-date" class="block font-medium text-slate-700 mb-1.5">Tanggal
                                        Penggunaan <span class="text-rose-500">*</span></label>
                                    <input id="sched-date" type="date" wire:model="spesific_date"
                                        class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                    @error('spesific_date')
                                        <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif

                            <div>
                                <label for="sched-semester" class="block font-medium text-slate-700 mb-1.5">Semester
                                    <span class="text-rose-500">*</span></label>
                                <input id="sched-semester" type="text" wire:model="semester"
                                    placeholder="Ganjil 2026/2027"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('semester')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="sched-start" class="block font-medium text-slate-700 mb-1.5">Jam Mulai
                                    <span class="text-rose-500">*</span></label>
                                <input id="sched-start" type="time" wire:model="start_time"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('start_time')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="sched-end" class="block font-medium text-slate-700 mb-1.5">Jam Selesai
                                    <span class="text-rose-500">*</span></label>
                                <input id="sched-end" type="time" wire:model="end_time"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('end_time')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="sched-course" class="block font-medium text-slate-700 mb-1.5">Mata Kuliah
                                    Praktikum <span class="text-rose-500">*</span></label>
                                <input id="sched-course" type="text" wire:model="course_name"
                                    placeholder="Contoh: Pemrograman Web Lanjut"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('course_name')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="sched-class" class="block font-medium text-slate-700 mb-1.5">Kode Kelas
                                    <span class="text-rose-500">*</span></label>
                                <input id="sched-class" type="text" wire:model="class_code" placeholder="R6A"
                                    class="w-full rounded-xl border-slate-200 uppercase font-mono focus:border-blue-600 focus:ring-blue-600">
                                @error('class_code')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="sched-quota" class="block font-medium text-slate-700 mb-1.5">Kuota Aslab
                                    <span class="text-rose-500">*</span></label>
                                <input id="sched-quota" type="number" min="1" max="10"
                                    wire:model="assistant_quota"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                            </div>

                            <div>
                                <label for="sched-lecturer" class="block font-medium text-slate-700 mb-1.5">Dosen
                                    Pengampu
                                    / Peminjam <span class="text-rose-500">*</span></label>
                                <input id="sched-lecturer" type="text" wire:model="lecturer_name"
                                    placeholder="Nama lengkap beserta gelar"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('lecturer_name')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="sched-status" class="block font-medium text-slate-700 mb-1.5">Status
                                    Jadwal
                                    <span class="text-rose-500">*</span></label>
                                <select id="sched-status" wire:model="status"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                    <option value="approved">Approved (Disetujui)</option>
                                    <option value="pending">Pending (Menunggu Persetujuan)</option>
                                    <option value="rejected">Rejected (Ditolak)</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                            <button type="button" wire:click="closeScheduleModal"
                                class="px-4 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="px-4 py-2 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 transition shadow-sm shadow-blue-600/20">
                                {{ $editingScheduleId ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    @endif

    <!-- Modal Konfirmasi Hapus -->
    @if ($confirmingDeleteId)
        <div x-data @keydown.escape.window="$wire.set('confirmingDeleteId', null)" role="dialog" aria-modal="true"
            class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-sm w-full p-5 shadow-xl space-y-4">
                <h3 class="text-sm font-bold text-slate-900">Hapus Jadwal Praktikum?</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Data jadwal beserta klaim asisten pada kelas ini akan
                    ikut terhapus secara permanen.</p>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('confirmingDeleteId', null)"
                        class="px-3.5 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition">Batal</button>
                    <button type="button" wire:click="deleteSchedule"
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-rose-600 text-white hover:bg-rose-700 transition">Ya,
                        Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
