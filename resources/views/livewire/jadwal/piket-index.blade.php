<div class="space-y-6">
    @if (session()->has('message') || session()->has('error'))
        @php $isError = session()->has('error'); @endphp
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4500)" x-show="show" x-transition
            role="status" class="fixed top-5 right-5 z-50 w-full max-w-sm bg-white rounded-xl border border-slate-200 shadow-lg p-4 flex items-start gap-3">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isError ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $isError ? 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z' : 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z' }}" />
                </svg>
            </div>
            <div class="flex-1 min-w-0 pt-0.5">
                <p class="text-xs font-semibold text-slate-800">{{ $isError ? 'Perhatian' : 'Berhasil' }}</p>
                <p class="text-xs text-slate-600 mt-0.5">{{ session('error') ?? session('message') }}</p>
            </div>
            <button type="button" @click="show = false" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100">&times;</button>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Absensi Piket (3 Shift)</h1>
            <p class="text-xs text-slate-500 mt-1">Pencatatan kehadiran bagi asisten yang telah mengklaim jadwal piket.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('jadwal.klaim-piket') }}" wire:navigate
                class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-blue-700 hover:bg-blue-50 transition">
                Ke Jadwal & Klaim Piket
            </a>
            <input type="date" wire:model.live="selectedDate" aria-label="Pilih tanggal"
                class="rounded-xl border-slate-200 text-xs text-slate-700 focus:border-blue-600 focus:ring-blue-600">
        </div>
    </div>

    <div class="flex items-center gap-2">
        <button type="button" wire:click="selectCampus('A')"
            class="px-4 py-2 rounded-xl text-xs font-semibold border transition {{ $activeCampus === 'A' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-blue-50' }}">
            Kampus A (LKMM 1–6)
        </button>
        <button type="button" wire:click="selectCampus('B')"
            class="px-4 py-2 rounded-xl text-xs font-semibold border transition {{ $activeCampus === 'B' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-blue-50' }}">
            Kampus B (LKMM 7–9)
        </button>
    </div>

    @if($this->session && ! $this->session->is_active)
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800">
            <p class="font-bold">Piket Kampus {{ $activeCampus }} pada tanggal ini ditiadakan oleh Admin.</p>
            <p class="text-rose-700 mt-0.5">{{ $this->session->notes }} — Tidak perlu melakukan absensi dan tidak memengaruhi rekap bulanan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            @foreach($shifts as $shiftNum => $info)
                @php $list = $this->shiftPickets->get($shiftNum, collect()); @endphp
                <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden flex flex-col">
                    <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">{{ $info['label'] }}</h2>
                            <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $info['time'] }}</p>
                        </div>
                        <span class="text-[11px] font-medium text-slate-500">{{ $list->count() }} terdaftar</span>
                    </div>

                    <div class="p-4 space-y-3 flex-1">
                        @forelse($list as $picket)
                            @php
                                $att = $picket->attendance;
                                $canManage = $picket->assistant_id === auth()->id() || auth()->user()?->isAdmin();
                                $badge = match($att?->status) {
                                    'hadir'      => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'izin'       => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'digantikan' => 'bg-purple-50 text-purple-700 border-purple-200',
                                    default      => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <div class="p-3 rounded-xl border border-slate-200/70 bg-slate-50/60 space-y-2.5 text-xs">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-800 truncate">{{ $picket->assistant?->name ?? 'Aslab' }}</p>
                                        @if($att && $att->status === 'hadir')
                                            <p class="text-[11px] text-slate-500 font-mono mt-0.5">
                                                Masuk: {{ substr($att->check_in_time ?? '', 0, 5) }}
                                                @if($att->check_out_time) &bull; Pulang: {{ substr($att->check_out_time, 0, 5) }} @endif
                                            </p>
                                        @endif
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $badge }}">
                                        {{ $att ? ucfirst($att->status) : 'Belum Absen' }}
                                    </span>
                                </div>

                                @if($att?->notes)
                                    <p class="text-[11px] text-slate-600 bg-white rounded-lg p-2 border border-slate-100">{{ $att->notes }}</p>
                                @endif

                                @if($canManage)
                                    <div class="flex flex-wrap gap-1.5">
                                        @if(! $att)
                                            <button type="button" wire:click="checkIn({{ $picket->id }})"
                                                class="flex-1 py-1.5 px-2.5 rounded-lg bg-blue-600 text-white font-semibold text-[11px] hover:bg-blue-700 transition">
                                                Absen Masuk
                                            </button>
                                            <button type="button" wire:click="openAttendanceModal({{ $picket->id }}, 'izin')"
                                                class="py-1.5 px-2.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 font-medium text-[11px] hover:bg-amber-100 transition">
                                                Izin / Ganti
                                            </button>
                                        @elseif($att->status === 'hadir' && ! $att->check_out_time)
                                            <button type="button" wire:click="checkOut({{ $picket->id }})"
                                                class="flex-1 py-1.5 px-2.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 font-semibold text-[11px] hover:bg-blue-100 transition">
                                                Absen Pulang
                                            </button>
                                            <button type="button" wire:click="openAttendanceModal({{ $picket->id }})"
                                                class="py-1.5 px-2.5 rounded-lg bg-slate-100 text-slate-600 font-medium text-[11px] hover:bg-slate-200 transition">
                                                Catatan
                                            </button>
                                        @else
                                            <button type="button" wire:click="openAttendanceModal({{ $picket->id }})"
                                                class="w-full py-1.5 rounded-lg bg-slate-100 text-slate-600 font-medium text-[11px] hover:bg-slate-200 transition">
                                                Ubah Status / Catatan
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="py-8 text-center text-xs text-slate-400">
                                Belum ada klaim jadwal di shift ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Modal Status / Catatan Absensi -->
    @if($showAttendanceModal && $targetPicketId)
        <div x-data @keydown.escape.window="$wire.set('showAttendanceModal', false)" role="dialog" aria-modal="true"
            class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-center justify-center p-4">
            <form wire:submit="saveAttendance" class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-5 shadow-xl space-y-4 text-xs">
                <h3 class="text-sm font-bold text-slate-900">Status & Catatan Kehadiran Piket</h3>
                <div>
                    <label for="picket-att-status" class="block font-medium text-slate-700 mb-1.5">Status Kehadiran</label>
                    <select id="picket-att-status" wire:model.live="status" class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600">
                        @foreach(\App\Models\PicketAttendance::STATUSES as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="picket-att-notes" class="block font-medium text-slate-700 mb-1.5">Catatan</label>
                    <textarea id="picket-att-notes" rows="3" wire:model="notes"
                        placeholder="{{ $status === 'digantikan' ? 'Tuliskan nama asisten pengganti & alasan...' : 'Contoh: Kondisi lab aman terkendali / alasan izin...' }}"
                        class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showAttendanceModal', false)" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-medium">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    @endif
</div>