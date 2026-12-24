<?php

namespace App\Livewire\Jadwal;

use App\Models\AssistantPicket;
use App\Models\PicketAttendance;
use App\Models\PicketSession;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PiketIndex extends Component
{
    public string $selectedDate;
    public string $activeCampus = 'A';
    public array $shifts = AssistantPicket::SHIFTS;

    // Modal Input / Edit Kehadiran
    public bool $showAttendanceModal = false;
    public ?int $targetPicketId = null;
    public string $status = 'hadir';
    public string $notes = '';

    public function mount(): void
    {
        $this->selectedDate = now()->toDateString();
    }

    public function selectCampus(string $campus): void
    {
        if (in_array($campus, ['A', 'B'])) {
            $this->activeCampus = $campus;
        }
    }

    #[Computed]
    public function session(): ?PicketSession
    {
        return PicketSession::whereDate('picket_date', $this->selectedDate)
            ->where('campus', $this->activeCampus)
            ->first();
    }

    #[Computed]
    public function shiftPickets()
    {
        if (! $this->session) {
            return collect([1 => collect(), 2 => collect(), 3 => collect()]);
        }

        $records = AssistantPicket::with(['assistant', 'attendance'])
            ->where('picket_session_id', $this->session->id)
            ->orderBy('created_at')
            ->get()
            ->groupBy('shift');

        return collect([1, 2, 3])->mapWithKeys(fn(int $s) => [$s => $records->get($s, collect())]);
    }

    public function checkIn(int $picketId): void
    {
        $picket = AssistantPicket::with(['picketSession', 'attendance'])->findOrFail($picketId);

        if (! $picket->picketSession?->is_active) {
            session()->flash('error', 'Piket pada tanggal ini ditiadakan oleh Admin.');
            return;
        }

        if ($picket->assistant_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return;
        }

        PicketAttendance::updateOrCreate(
            ['assistant_picket_id' => $picket->id],
            [
                'status'        => 'hadir',
                'check_in_time' => $picket->attendance?->check_in_time ?? now()->format('H:i:s'),
            ]
        );

        unset($this->shiftPickets);
        session()->flash('message', "Absen masuk piket Shift {$picket->shift} berhasil dicatat.");
    }

    public function checkOut(int $picketId): void
    {
        $picket = AssistantPicket::with('attendance')->findOrFail($picketId);

        if (! $picket->attendance || ($picket->assistant_id !== auth()->id() && ! auth()->user()?->isAdmin())) {
            return;
        }

        $picket->attendance->update([
            'check_out_time' => now()->format('H:i:s'),
        ]);

        unset($this->shiftPickets);
        session()->flash('message', "Absen pulang piket Shift {$picket->shift} berhasil dicatat.");
    }

    public function openAttendanceModal(int $picketId, string $defaultStatus = 'izin'): void
    {
        $picket = AssistantPicket::with('attendance')->findOrFail($picketId);

        if ($picket->assistant_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return;
        }

        $this->targetPicketId = $picket->id;
        $this->status = $picket->attendance?->status ?? $defaultStatus;
        $this->notes = $picket->attendance?->notes ?? '';
        $this->resetValidation();
        $this->showAttendanceModal = true;
    }

    public function saveAttendance(): void
    {
        $this->validate([
            'status' => ['required', Rule::in(array_keys(PicketAttendance::STATUSES))],
            'notes'  => ['nullable', 'string', 'max:500'],
        ]);

        $picket = AssistantPicket::with(['picketSession', 'attendance'])->findOrFail($this->targetPicketId);

        if (! $picket->picketSession?->is_active) {
            session()->flash('error', 'Piket pada tanggal ini ditiadakan oleh Admin.');
            $this->showAttendanceModal = false;
            return;
        }

        if ($picket->assistant_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return;
        }

        $isPresent = $this->status === 'hadir';

        PicketAttendance::updateOrCreate(
            ['assistant_picket_id' => $picket->id],
            [
                'status'         => $this->status,
                'check_in_time'  => $isPresent ? ($picket->attendance?->check_in_time ?? now()->format('H:i:s')) : null,
                'check_out_time' => $isPresent ? $picket->attendance?->check_out_time : null,
                'notes'          => trim($this->notes) ?: null,
            ]
        );

        $this->showAttendanceModal = false;
        unset($this->shiftPickets);
        session()->flash('message', 'Kehadiran piket berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.jadwal.piket-index');
    }
}