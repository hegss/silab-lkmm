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
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Absensi Aslab</h1>
            <p class="text-xs text-slate-500 mt-1">Catat kehadiran asisten praktikum dan dosen pengampu sesuai jadwal
                yang telah diklaim.</p>
        </div>

        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 active:bg-blue-800 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Catat Absensi</span>
        </button>
    </div>

    <!-- Pintasan Jadwal Praktikum Saya Hari Ini -->
    @if ($this->todaySchedules->isNotEmpty())
        <div
            class="bg-gradient-to-r from-blue-50/90 via-indigo-50/50 to-white rounded-2xl border border-blue-200/70 p-4 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-blue-900">
                        Jadwal Anda Hari Ini — {{ \App\Models\LabSchedule::DAYS[now()->dayOfWeekIso] }},
                        {{ now()->format('d M Y') }}
                    </h2>
                </div>
                <span class="text-[11px] font-medium text-blue-700">{{ $this->todaySchedules->count() }} kelas</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach ($this->todaySchedules as $todayAs)
                    @php
                        $ls = $todayAs->labSchedule;
                        $alreadyFilled = $todayAs->attendances->isNotEmpty();
                        $campus = $ls?->lab?->campus ?? 'A';
                    @endphp
                    <div
                        class="bg-white rounded-xl border border-slate-200/80 p-3.5 flex flex-col justify-between gap-3 shadow-xs">
                        <div class="space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span
                                    class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $campus === 'B' ? 'bg-indigo-50 text-indigo-700' : 'bg-blue-50 text-blue-700' }}">
                                    Kampus {{ $campus }} &bull; {{ $ls?->lab?->name }}
                                </span>
                                <span class="text-[11px] font-mono text-slate-500">
                                    {{ substr($ls->start_time, 0, 5) }}–{{ substr($ls->end_time, 0, 5) }}
                                </span>
                            </div>
                            <p class="text-xs font-bold text-slate-900 line-clamp-1 pt-0.5">{{ $ls?->course_name }}</p>
                            <p class="text-[11px] text-slate-500">Kelas <span
                                    class="font-mono font-semibold text-slate-700">{{ $ls?->class_code }}</span> &bull;
                                {{ $ls?->lecturer_name }}</p>
                        </div>

                        @if ($alreadyFilled)
                            <div
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-semibold border border-emerald-200/70">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>Sudah Diabsen</span>
                            </div>
                        @else
                            <button type="button" wire:click="openCreateModal({{ $todayAs->id }})"
                                class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700 text-[11px] font-semibold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                </svg>
                                <span>Isi Absensi Sekarang</span>
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Kehadiran</p>
                <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $this->summary['total'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Aslab Hadir</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1 tabular-nums">
                    {{ $this->summary['assistant_hadir'] }}</p>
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
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Izin / Digantikan</p>
                <p class="text-2xl font-bold text-amber-600 mt-1 tabular-nums">{{ $this->summary['assistant_other'] }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Dosen Hadir</p>
                <p class="text-2xl font-bold text-indigo-600 mt-1 tabular-nums">{{ $this->summary['lecturer_hadir'] }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Absensi Aslab -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
        <div class="p-4 border-b border-slate-100 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
            <div class="relative w-full xl:w-80">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" wire:model.live.debounce.400ms="search"
                    aria-label="Cari nama asisten, NPM, matkul, kelas, atau dosen"
                    placeholder="Cari asisten, NPM, matkul, atau dosen..."
                    class="w-full pl-9 pr-3.5 py-2 rounded-xl border-slate-200 text-xs text-slate-700 placeholder:text-slate-400 focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <input type="month" wire:model.live="monthFilter" aria-label="Filter bulan"
                    class="w-full sm:w-40 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">

                <select wire:model.live="campusFilter" aria-label="Filter kampus"
                    class="w-full sm:w-36 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Semua Kampus</option>
                    <option value="A">Kampus A (1–6)</option>
                    <option value="B">Kampus B (7–9)</option>
                </select>

                <select wire:model.live="assistantStatusFilter" aria-label="Filter status asisten"
                    class="w-full sm:w-36 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Status Aslab</option>
                    @foreach ($assistantStatuses as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>

                <select wire:model.live="lecturerStatusFilter" aria-label="Filter kehadiran dosen"
                    class="w-full sm:w-36 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                    <option value="">Status Dosen</option>
                    @foreach ($lecturerStatuses as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr
                        class="bg-slate-50/80 border-b border-slate-200/70 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <th class="py-3.5 px-4">Hari, Tanggal & Jam</th>
                        <th class="py-3.5 px-4">Asisten (NPM)</th>
                        <th class="py-3.5 px-4">Praktikum & Ruangan</th>
                        <th class="py-3.5 px-4">Dosen Pengampu</th>
                        <th class="py-3.5 px-4">Status Aslab</th>
                        <th class="py-3.5 px-4">Catatan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($this->attendances as $item)
                        @php
                            $as = $item->assistantSchedule;
                            $user = $as?->user;
                            $ls = $as?->labSchedule;
                            $lab = $ls?->lab;

                            $asBadge = match ($item->assistant_status) {
                                'hadir' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                'izin' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                'digantikan' => 'bg-purple-50 text-purple-700 border-purple-200/80',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                            $lecBadge = match ($item->lecturer_attendance) {
                                'hadir' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70',
                                'izin' => 'bg-amber-50 text-amber-700 border-amber-200/70',
                                'tidak_hadir' => 'bg-rose-50 text-rose-700 border-rose-200/70',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <p class="font-semibold text-slate-800">{{ $item->day_name }},
                                    {{ $item->attendance_date->format('d M Y') }}</p>
                                <p class="text-[11px] text-slate-500 font-mono mt-0.5">
                                    {{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <p class="font-semibold text-slate-800">{{ $user?->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $user?->npm ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-slate-800">{{ $ls?->course_name ?? '-' }}</p>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                    <span
                                        class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-mono font-semibold text-[11px]">
                                        {{ $ls?->class_code ?? '-' }}
                                    </span>
                                    <span
                                        class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium text-[11px]">
                                        {{ $lab?->name ?? '-' }} (K.{{ $lab?->campus ?? 'A' }})
                                    </span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="text-slate-700 font-medium">{{ $ls?->lecturer_name ?? '-' }}</p>
                                <span
                                    class="inline-flex mt-1 px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $lecBadge }}">
                                    {{ $lecturerStatuses[$item->lecturer_attendance] ?? $item->lecturer_attendance }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $asBadge }}">
                                    {{ $assistantStatuses[$item->assistant_status] ?? $item->assistant_status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 max-w-[200px]">
                                @if ($item->notes)
                                    <p class="text-slate-600 line-clamp-2 text-[11px] leading-relaxed"
                                        title="{{ $item->notes }}">{{ $item->notes }}</p>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" wire:click="openEditModal({{ $item->id }})"
                                        aria-label="Edit absensi"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-blue-700 hover:bg-blue-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                        wire:click="$set('confirmingDeleteId', {{ $item->id }})"
                                        aria-label="Hapus absensi"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-rose-700 hover:bg-rose-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-xs font-medium text-slate-500">
                                Belum ada catatan absensi aslab yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->attendances->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $this->attendances->links('vendor.livewire.compact-tailwind') }}
            </div>
        @endif
    </div>

    <!-- Modal Catat / Edit Absensi -->
    @if ($showModal)
        <div x-data @keydown.escape.window="$wire.closeModal()" role="dialog" aria-modal="true"
            aria-labelledby="modal-absensi-title"
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-xl w-full shadow-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 id="modal-absensi-title" class="text-sm font-bold text-slate-900">
                            {{ $editingAttendanceId ? 'Edit Absensi Praktikum' : 'Catat Absensi Praktikum' }}
                        </h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">Nama asisten, NPM, matkul, kelas, ruangan & dosen
                            terhubung otomatis dari jadwal.</p>
                    </div>
                    <button type="button" wire:click="closeModal" aria-label="Tutup modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="saveAttendance" class="p-5 space-y-4 text-xs">
                    <!-- Pilih Jadwal Aslab -->
                    <div>
                        <label for="abs-schedule" class="block font-medium text-slate-700 mb-1.5">
                            Jadwal Praktikum <span class="text-rose-500">*</span>
                        </label>
                        <select id="abs-schedule" wire:model.live="assistant_schedule_id"
                            class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                            <option value="">-- Pilih Jadwal Praktikum --</option>
                            @foreach ($this->availableSchedules as $sched)
                                @php
                                    $sls = $sched->labSchedule;
                                    $lblAslab = auth()->user()?->isAdmin() ? "[{$sched->user?->name}] " : '';
                                @endphp
                                <option value="{{ $sched->id }}">
                                    {{ $lblAslab }}{{ $sls?->day_name }}
                                    ({{ substr($sls?->start_time ?? '', 0, 5) }}–{{ substr($sls?->end_time ?? '', 0, 5) }})
                                    — {{ $sls?->course_name }} ({{ $sls?->class_code }}) &bull;
                                    {{ $sls?->lab?->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assistant_schedule_id')
                            <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tanggal + Hari Otomatis & Jam -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-3">
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="abs-date" class="font-medium text-slate-700">
                                    Tanggal Praktikum <span class="text-rose-500">*</span>
                                </label>
                                <span
                                    class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-semibold text-[11px]">
                                    Hari: {{ $this->previewDayName }}
                                </span>
                            </div>
                            <input id="abs-date" type="date" wire:model.live="attendance_date"
                                class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                            @error('attendance_date')
                                <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sm:col-span-3 grid grid-cols-2 gap-4">
                            <div>
                                <label for="abs-start" class="block font-medium text-slate-700 mb-1.5">Jam Mulai <span
                                        class="text-rose-500">*</span></label>
                                <input id="abs-start" type="time" wire:model="start_time"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('start_time')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="abs-end" class="block font-medium text-slate-700 mb-1.5">Jam Selesai
                                    <span class="text-rose-500">*</span></label>
                                <input id="abs-end" type="time" wire:model="end_time"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('end_time')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Kehadiran Dosen & Status Asisten -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="abs-lecturer" class="block font-medium text-slate-700 mb-1.5">Kehadiran Dosen
                                <span class="text-rose-500">*</span></label>
                            <select id="abs-lecturer" wire:model="lecturer_attendance"
                                class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @foreach ($lecturerStatuses as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('lecturer_attendance')
                                <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="abs-assistant" class="block font-medium text-slate-700 mb-1.5">Status Asisten
                                <span class="text-rose-500">*</span></label>
                            <select id="abs-assistant" wire:model.live="assistant_status"
                                class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @foreach ($assistantStatuses as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('assistant_status')
                                <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div>
                        <label for="abs-notes" class="block font-medium text-slate-700 mb-1.5">Catatan Tambahan /
                            Kondisi Praktikum</label>
                        <textarea id="abs-notes" rows="3" wire:model="notes"
                            placeholder="{{ $assistant_status === 'digantikan' ? 'Tuliskan nama asisten pengganti beserta alasan...' : 'Contoh: Praktikum berjalan lancar, seluruh PC aktif...' }}"
                            class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600"></textarea>
                        @error('notes')
                            <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-60 transition shadow-sm shadow-blue-600/20">
                            <svg wire:loading.remove wire:target="saveAttendance" class="w-4 h-4" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>{{ $editingAttendanceId ? 'Simpan Perubahan' : 'Simpan Absensi' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal Konfirmasi Hapus -->
    @if ($confirmingDeleteId)
        <div x-data @keydown.escape.window="$wire.set('confirmingDeleteId', null)" role="dialog" aria-modal="true"
            class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-sm w-full p-5 shadow-xl space-y-4">
                <h3 class="text-sm font-bold text-slate-900">Hapus Data Absensi?</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Catatan kehadiran praktikum pada tanggal ini akan
                    dihapus permanen.</p>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('confirmingDeleteId', null)"
                        class="px-3.5 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition">Batal</button>
                    <button type="button" wire:click="deleteAttendance"
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-rose-600 text-white hover:bg-rose-700 transition">Ya,
                        Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
