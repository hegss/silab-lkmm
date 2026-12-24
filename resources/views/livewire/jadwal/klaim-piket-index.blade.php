<div class="space-y-6">
    @if (session()->has('message') || session()->has('error'))
        @php $isError = session()->has('error'); @endphp
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4500)" x-show="show" x-transition role="status"
            class="fixed top-5 right-5 z-50 w-full max-w-sm bg-white rounded-xl border border-slate-200 shadow-lg p-4 flex items-start gap-3">
            <div
                class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isError ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="{{ $isError ? 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z' : 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z' }}" />
                </svg>
            </div>
            <div class="flex-1 min-w-0 pt-0.5">
                <p class="text-xs font-semibold text-slate-800">{{ $isError ? 'Perhatian' : 'Berhasil' }}</p>
                <p class="text-xs text-slate-600 mt-0.5">{{ session('error') ?? session('message') }}</p>
            </div>
            <button type="button" @click="show = false"
                class="p-1 rounded-lg text-slate-400 hover:bg-slate-100">&times;</button>
        </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Jadwal & Klaim Piket</h1>
            <p class="text-xs text-slate-500 mt-1">Pilih tanggal & kampus untuk mengklaim shift piket. Pencatatan
                kehadiran dilakukan di menu Absensi Piket.</p>
        </div>

        <div class="flex items-center gap-2">
            <label for="klaim-piket-date" class="text-xs font-medium text-slate-600">Tanggal:</label>
            <input id="klaim-piket-date" type="date" wire:model.live="selectedDate"
                class="rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
        </div>
    </div>

    <!-- Tab Kampus & Kontrol Admin -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="selectCampus('A')"
                class="px-4 py-2 rounded-xl text-xs font-semibold border transition {{ $activeCampus === 'A' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-blue-50' }}">
                Kampus A (LKMM 1–6)
            </button>
            <button type="button" wire:click="selectCampus('B')"
                class="px-4 py-2 rounded-xl text-xs font-semibold border transition {{ $activeCampus === 'B' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-blue-50' }}">
                Kampus B (LKMM 7–9)
            </button>
            <span
                class="px-2.5 py-1.5 rounded-lg text-[11px] font-medium border {{ $this->practicumCount > 0 ? 'bg-blue-50 text-blue-700 border-blue-100' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                {{ $this->practicumCount }} jadwal praktikum terdaftar hari ini
            </span>
        </div>

        @if (auth()->user()?->isAdmin())
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" wire:click="openQuotaModal"
                    class="px-3.5 py-2 rounded-xl text-xs font-medium bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                    Atur Kuota ({{ $this->quotaPerShift }}/shift)
                </button>
                @if ($this->isSessionActive)
                    <button type="button" wire:click="openDisableModal"
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition">
                        Tiadakan Piket
                    </button>
                @else
                    <button type="button" wire:click="enableSession"
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-600 text-white hover:bg-emerald-700 transition">
                        Aktifkan Kembali Piket
                    </button>
                @endif
            </div>
        @endif
    </div>

    <!-- Banner Status Operasional -->
    @if (!$this->isSessionActive)
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
            </svg>
            <div class="text-xs">
                <p class="font-bold text-rose-800">Piket Kampus {{ $activeCampus }} Ditiadakan</p>
                <p class="text-rose-700 mt-0.5">
                    {{ $this->session?->notes ?? 'Tidak ada pelaksanaan piket pada tanggal ini.' }}</p>
            </div>
        </div>
    @elseif($this->practicumCount === 0)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div class="text-xs">
                <p class="font-semibold text-amber-900">Tidak ada jadwal praktikum aktif di Kampus {{ $activeCampus }}
                    pada tanggal ini.</p>
                <p class="text-amber-700 mt-0.5">Admin dapat menyesuaikan dengan menekan <strong>Tiadakan Piket</strong>
                    jika operasional kampus diliburkan.</p>
            </div>
        </div>
    @endif

    <!-- Grid 3 Shift -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        @foreach ($shifts as $shiftNum => $info)
            @php
                $list = $this->shiftPickets->get($shiftNum, collect());
                $count = $list->count();
                $quota = $this->quotaPerShift;
                $isFull = $count >= $quota;
                $myClaim = $list->firstWhere('assistant_id', auth()->id());
            @endphp

            <div
                class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden flex flex-col {{ !$this->isSessionActive ? 'opacity-60' : '' }}">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">{{ $info['label'] }}</h2>
                        <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $info['time'] }}</p>
                    </div>
                    <span
                        class="px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $isFull ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-blue-50 text-blue-700 border-blue-200' }}">
                        {{ $count }}/{{ $quota }} orang
                    </span>
                </div>

                <div class="p-4 flex-1 space-y-2">
                    @forelse($list as $picket)
                        <div
                            class="p-2.5 rounded-xl border border-slate-100 bg-slate-50/70 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-slate-800 truncate">
                                    {{ $picket->assistant?->name ?? 'Aslab' }}</p>
                                @if ($picket->attendance)
                                    <span class="text-[10px] font-semibold text-emerald-600">Absensi tercatat
                                        ({{ ucfirst($picket->attendance->status) }})</span>
                                @else
                                    <span class="text-[10px] text-slate-400">Menunggu absensi</span>
                                @endif
                            </div>

                            @if (($picket->assistant_id === auth()->id() || auth()->user()?->isAdmin()) && !$picket->attendance)
                                <button type="button" wire:click="cancelClaim({{ $picket->id }})"
                                    title="Batalkan klaim"
                                    class="px-2 py-1 rounded-lg text-[11px] font-medium text-rose-600 hover:bg-rose-50 transition">
                                    Batal
                                </button>
                            @endif
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-400">Belum ada asisten yang mengklaim.</div>
                    @endforelse
                </div>

                <div class="p-4 pt-0">
                    @if (!$this->isSessionActive)
                        <div class="w-full py-2 text-center rounded-xl text-xs font-medium bg-slate-100 text-slate-500">
                            Ditiadakan</div>
                    @elseif($myClaim)
                        <div
                            class="w-full py-2 text-center rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                            Sudah Anda Klaim</div>
                    @elseif($isFull)
                        <div class="w-full py-2 text-center rounded-xl text-xs font-medium bg-slate-100 text-slate-400">
                            Kuota Penuh</div>
                    @else
                        <button type="button" wire:click="claimShift({{ $shiftNum }})"
                            class="w-full py-2.5 rounded-xl text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 transition shadow-sm shadow-blue-600/20">
                            Klaim Shift {{ $shiftNum }}
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal Tiadakan Piket -->
    @if ($showDisableModal)
        <div x-data @keydown.escape.window="$wire.set('showDisableModal', false)" role="dialog" aria-modal="true"
            class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-5 shadow-xl space-y-4 text-xs">
                <h3 class="text-sm font-bold text-slate-900">Tiadakan Piket Kampus {{ $activeCampus }}</h3>
                <p class="text-slate-500">Aslab tidak dapat mengklaim atau mengisi absensi pada tanggal ini dan tidak
                    dihitung dalam rekap ketidakhadiran.</p>
                <div>
                    <label for="disable-reason" class="block font-medium text-slate-700 mb-1.5">Alasan</label>
                    <input id="disable-reason" type="text" wire:model="disableReason"
                        placeholder="Contoh: Tidak ada praktikum seharian penuh"
                        class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showDisableModal', false)"
                        class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-medium">Batal</button>
                    <button type="button" wire:click="disableSession"
                        class="px-4 py-2 rounded-xl bg-rose-600 text-white font-semibold hover:bg-rose-700">Konfirmasi
                        Tiadakan</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Ubah Kuota -->
    @if ($showQuotaModal)
        <div x-data @keydown.escape.window="$wire.set('showQuotaModal', false)" role="dialog" aria-modal="true"
            class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
            <form wire:submit="saveQuota"
                class="bg-white rounded-2xl border border-slate-200 max-w-sm w-full p-5 shadow-xl space-y-4 text-xs">
                <h3 class="text-sm font-bold text-slate-900">Atur Kuota Piket (Kampus {{ $activeCampus }})</h3>
                <div>
                    <label for="quota-input" class="block font-medium text-slate-700 mb-1.5">Kuota per Shift</label>
                    <input id="quota-input" type="number" min="1" max="10" wire:model="quotaInput"
                        class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                    @error('quotaInput')
                        <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showQuotaModal', false)"
                        class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-medium">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    @endif
</div>
