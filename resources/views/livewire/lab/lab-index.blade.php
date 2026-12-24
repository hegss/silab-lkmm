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
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Data Ruangan Laboratorium</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola daftar ruangan lab komputer, kapasitas meja, dan status
                operasionalnya.</p>
        </div>
        <button type="button" wire:click="openCreateForm"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 active:bg-blue-800 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Ruangan Lab</span>
        </button>
    </div>

    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Ruangan -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Ruangan</p>
                <p class="text-2xl font-bold text-blue-600 mt-1 tabular-nums">{{ $this->summary['total'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                </svg>
            </div>
        </div>

        <!-- Ruangan Aktif -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ruangan Aktif</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1 tabular-nums">{{ $this->summary['active'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <!-- Maintenance -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Maintenance</p>
                <p class="text-2xl font-bold text-amber-600 mt-1 tabular-nums">{{ $this->summary['maintenance'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                </svg>
            </div>
        </div>

        <!-- Total Kapasitas -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Kapasitas</p>
                <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">
                    {{ $this->summary['total_capacity'] }}
                    <span class="text-xs font-medium text-slate-400">kursi</span>
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Tabel Data Ruangan Lab -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
        <!-- Toolbar Pencarian & Filter -->
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="relative w-full sm:w-80">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" wire:model.live.debounce.600ms="search"
                    aria-label="Cari kode, nama lab, atau lokasi" placeholder="Cari kode, nama lab, atau lokasi..."
                    class="w-full pl-9 pr-3.5 py-2 rounded-xl border-slate-200 text-xs text-slate-700 placeholder:text-slate-400 focus:border-blue-600 focus:ring-blue-600">
            </div>

            <select wire:model.live="statusFilter" aria-label="Filter berdasarkan status ruangan"
                class="w-full sm:w-44 py-2 rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
                <option value="">Semua Status</option>
                <option value="active">Aktif</option>
                <option value="maintenance">Maintenance</option>
                <option value="closed">Ditutup</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr
                        class="bg-slate-50/80 border-b border-slate-200/70 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                        <th class="py-3.5 px-4 w-12">No</th>
                        <th class="py-3.5 px-4">Kode</th>
                        <th class="py-3.5 px-4">Lokasi Kampus</th>
                        <th class="py-3.5 px-4">Nama Ruangan Lab</th>
                        <th class="py-3.5 px-4">Lokasi</th>
                        <th class="py-3.5 px-4">Kapasitas</th>
                        <th class="py-3.5 px-4">Unit PC</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($this->labs as $index => $lab)
                        @php
                            $badge = match ($lab->status) {
                                'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                'maintenance' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                'closed' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                            $statusLabel = match ($lab->status) {
                                'active' => 'Aktif',
                                'maintenance' => 'Maintenance',
                                'closed' => 'Ditutup',
                                default => $lab->status,
                            };
                        @endphp
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="py-3.5 px-4 text-slate-400 tabular-nums">{{ $this->labs->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span
                                    class="inline-flex px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono font-semibold text-[11px]">
                                    {{ $lab->code }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span
                                    class="inline-flex px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono font-semibold text-[11px]">
                                    Kampus {{ $lab->campus }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-slate-800">{{ $lab->name }}</p>
                                @if ($lab->description)
                                    <p class="text-[11px] text-slate-500 truncate max-w-xs mt-0.5">
                                        {{ $lab->description }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $lab->room_location }}</td>
                            <td class="py-3.5 px-4 text-slate-700 font-medium tabular-nums">{{ $lab->capacity }}</td>
                            <td class="py-3.5 px-4 text-slate-700 tabular-nums">{{ $lab->computers_count }} unit</td>
                            <td class="py-3.5 px-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $badge }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="openEditForm({{ $lab->id }})"
                                        aria-label="Edit ruangan {{ $lab->name }}"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                        <span>Edit</span>
                                    </button>
                                    <button type="button" wire:click="confirmDelete({{ $lab->id }})"
                                        aria-label="Hapus ruangan {{ $lab->name }}"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 px-4 text-center">
                                <div class="inline-flex flex-col items-center gap-2 text-slate-400">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                    </svg>
                                    <p class="text-xs font-medium text-slate-500">Belum ada data ruangan lab yang
                                        sesuai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->labs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $this->labs->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form Tambah / Edit Ruangan Lab -->
    @if ($showForm)
        <template x-teleport="body">
            <div x-data @keydown.escape.window="$wire.cancelForm()" role="dialog" aria-modal="true"
                aria-labelledby="modal-lab-title"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl border border-slate-200 max-w-2xl w-full shadow-xl overflow-hidden">
                    <!-- Header Modal -->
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
                                <h2 id="modal-lab-title" class="text-sm font-bold text-slate-900">
                                    {{ $editingLabId ? 'Edit Data Ruangan Lab' : 'Tambah Ruangan Lab Baru' }}
                                </h2>
                                <p class="text-[11px] text-slate-500">Lengkapi informasi kode, kapasitas, dan lokasi
                                    ruangan.</p>
                            </div>
                        </div>

                        <button type="button" wire:click="cancelForm" aria-label="Tutup modal"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Body Form -->
                    <form wire:submit="save" class="p-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label for="lab-code" class="block font-medium text-slate-700 mb-1.5">
                                    Kode Lab <span class="text-rose-500">*</span>
                                </label>
                                <input id="lab-code" type="text" wire:model="code" placeholder="LAB-03"
                                    class="w-full rounded-xl border-slate-200 uppercase font-mono focus:border-blue-600 focus:ring-blue-600">
                                @error('code')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="lab-capacity" class="block font-medium text-slate-700 mb-1.5">
                                    Kapasitas (Kursi/PC) <span class="text-rose-500">*</span>
                                </label>
                                <input id="lab-capacity" type="number" min="1" max="300"
                                    wire:model="capacity"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('capacity')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="lab-name" class="block font-medium text-slate-700 mb-1.5">
                                    Nama Laboratorium <span class="text-rose-500">*</span>
                                </label>
                                <input id="lab-name" type="text" wire:model="name"
                                    placeholder="Lab Rekayasa Perangkat Lunak"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('name')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="lab-location" class="block font-medium text-slate-700 mb-1.5">
                                    Lokasi Ruangan <span class="text-rose-500">*</span>
                                </label>
                                <input id="lab-location" type="text" wire:model="room_location"
                                    placeholder="Gedung B Lantai 2 R.201"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                @error('room_location')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="lab-status" class="block font-medium text-slate-700 mb-1.5">
                                    Status Ruangan <span class="text-rose-500">*</span>
                                </label>
                                <select id="lab-status" wire:model="status"
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                                    <option value="active">Aktif</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="closed">Ditutup</option>
                                </select>
                                @error('status')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="lab-description" class="block font-medium text-slate-700 mb-1.5">
                                    Keterangan / Catatan
                                </label>
                                <textarea id="lab-description" rows="2" wire:model="description"
                                    placeholder="Catatan fasilitas, AC, proyektor, atau aturan ruang..."
                                    class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600"></textarea>
                                @error('description')
                                    <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Footer Modal -->
                        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                            <button type="button" wire:click="cancelForm"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Batal</span>
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-60 transition shadow-sm shadow-blue-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                                <svg wire:loading.remove wire:target="save" class="w-4 h-4" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <svg wire:loading wire:target="save" class="w-4 h-4 animate-spin" fill="none"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span>{{ $editingLabId ? 'Simpan Perubahan' : 'Simpan Ruangan' }}</span>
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
            aria-labelledby="modal-delete-title"
            class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-5 space-y-4 shadow-xl">
                <div class="flex items-start gap-3.5">
                    <div
                        class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-delete-title" class="text-sm font-bold text-slate-900">Hapus Ruangan
                            Laboratorium?</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Data ruangan yang dihapus tidak dapat dikembalikan. Seluruh unit PC dan jadwal yang terkait
                            dengan ruangan ini juga akan ikut terhapus.
                        </p>
                    </div>
                </div>

                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button" wire:click="$set('confirmingDeleteId', null)"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>Batal</span>
                    </button>
                    <button type="button" wire:click="deleteLab" wire:loading.attr="disabled"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-rose-600 text-white hover:bg-rose-700 disabled:opacity-60 transition shadow-sm shadow-rose-600/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 focus-visible:ring-offset-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                        <span>Ya, Hapus</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
