<?php

namespace App\Livewire\Jadwal;

use App\Models\AssistantPicket;
use App\Models\Lab;
use App\Models\LabSchedule;
use App\Models\PicketSession;
use Carbon\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class KlaimPiketIndex extends Component
{
    public string $selectedDate;
    public string $activeCampus = 'A';
    public array $shifts = AssistantPicket::SHIFTS;

    // Modal Admin: Tiadakan Piket
    public bool $showDisableModal = false;
    public string $disableReason = '';

    // Modal Admin: Ubah Kuota per Shift
    public bool $showQuotaModal = false;
    public int $quotaInput = 2;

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
    public function isSessionActive(): bool
    {
        return $this->session ? $this->session->is_active : true;
    }

    #[Computed]
    public function quotaPerShift(): int
    {
        return $this->session?->quota_per_shift ?? (Lab::PICKET_QUOTA[$this->activeCampus] ?? 2);
    }

    #[Computed]
    public function practicumCount(): int
    {
        $dayIso = Carbon::parse($this->selectedDate)->dayOfWeekIso;

        return LabSchedule::where('status', 'approved')
            ->whereHas('lab', fn($q) => $q->where('campus', $this->activeCampus))
            ->where(function ($q) use ($dayIso) {
                $q->where(function ($reg) use ($dayIso) {
                    $reg->where('type', 'regular')
                        ->where('day_of_week', $dayIso);
                })->orWhere(function ($book) {
                    $book->where('type', 'booking')
                        ->whereDate('spesific_date', $this->selectedDate);
                });
            })
            ->count();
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

    private function resolveOrCreateSession(): PicketSession
    {
        $existing = $this->session;
        if ($existing) {
            return $existing;
        }

        return PicketSession::create([
            'picket_date'     => $this->selectedDate,
            'campus'          => $this->activeCampus,
            'is_active'       => true,
            'quota_per_shift' => Lab::PICKET_QUOTA[$this->activeCampus] ?? 2,
            'updated_by'      => auth()->id(),
        ]);
    }

    // --- AKSI KLAIM ASLAB ---

    public function claimShift(int $shift): void
    {
        if (! isset($this->shifts[$shift])) {
            return;
        }

        if (! $this->isSessionActive) {
            session()->flash('error', "Piket Kampus {$this->activeCampus} pada tanggal ini ditiadakan.");
            return;
        }

        $userId = auth()->id();

        // Cek bentrok lintas kampus pada tanggal & shift yang sama
        $conflict = AssistantPicket::where('assistant_id', $userId)
            ->where('shift', $shift)
            ->whereHas('picketSession', fn($q) => $q->whereDate('picket_date', $this->selectedDate))
            ->exists();

        if ($conflict) {
            session()->flash('error', "Anda sudah mengklaim Shift {$shift} pada tanggal tersebut.");
            return;
        }

        $session = $this->resolveOrCreateSession();

        $currentCount = AssistantPicket::where('picket_session_id', $session->id)
            ->where('shift', $shift)
            ->count();

        if ($currentCount >= $session->quota_per_shift) {
            session()->flash('error', "Kuota Kampus {$this->activeCampus} Shift {$shift} sudah penuh ({$session->quota_per_shift} orang).");
            return;
        }

        AssistantPicket::create([
            'picket_session_id' => $session->id,
            'assistant_id'      => $userId,
            'shift'             => $shift,
        ]);

        unset($this->session, $this->shiftPickets);
        session()->flash('message', "Berhasil mengklaim jadwal piket Kampus {$this->activeCampus} — Shift {$shift}.");
    }

    public function cancelClaim(int $picketId): void
    {
        $picket = AssistantPicket::with('attendance')->findOrFail($picketId);

        if ($picket->assistant_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return;
        }

        if ($picket->attendance) {
            session()->flash('error', 'Klaim tidak dapat dibatalkan karena absensi untuk shift ini sudah tercatat.');
            return;
        }

        $picket->delete();
        unset($this->shiftPickets);
        session()->flash('message', 'Klaim jadwal piket berhasil dibatalkan.');
    }

    // --- AKSI KONTROL ADMIN ---

    public function openDisableModal(): void
    {
        if (! auth()->user()?->isAdmin()) {
            return;
        }

        $this->disableReason = $this->session?->notes
            ?? ($this->practicumCount === 0 ? 'Tidak ada jadwal praktikum seharian penuh.' : '');
        $this->showDisableModal = true;
    }

    public function disableSession(): void
    {
        if (! auth()->user()?->isAdmin()) {
            return;
        }

        $session = $this->resolveOrCreateSession();
        $session->update([
            'is_active'  => false,
            'notes'      => trim($this->disableReason) ?: 'Piket ditiadakan oleh Admin.',
            'updated_by' => auth()->id(),
        ]);

        $this->showDisableModal = false;
        unset($this->session, $this->isSessionActive);
        session()->flash('message', "Piket Kampus {$this->activeCampus} tanggal " . Carbon::parse($this->selectedDate)->format('d M Y') . ' berhasil ditiadakan.');
    }

    public function enableSession(): void
    {
        if (! auth()->user()?->isAdmin()) {
            return;
        }

        $session = $this->resolveOrCreateSession();
        $session->update([
            'is_active'  => true,
            'notes'      => null,
            'updated_by' => auth()->id(),
        ]);

        unset($this->session, $this->isSessionActive);
        session()->flash('message', "Piket Kampus {$this->activeCampus} tanggal " . Carbon::parse($this->selectedDate)->format('d M Y') . ' diaktifkan kembali.');
    }

    public function openQuotaModal(): void
    {
        if (! auth()->user()?->isAdmin()) {
            return;
        }

        $this->quotaInput = $this->quotaPerShift;
        $this->showQuotaModal = true;
    }

    public function saveQuota(): void
    {
        if (! auth()->user()?->isAdmin()) {
            return;
        }

        $this->validate([
            'quotaInput' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $maxClaimed = $this->shiftPickets->map->count()->max() ?? 0;
        if ($this->quotaInput < $maxClaimed) {
            $this->addError('quotaInput', "Kuota tidak boleh lebih kecil dari jumlah klaim tertinggi saat ini ({$maxClaimed} orang).");
            return;
        }

        $session = $this->resolveOrCreateSession();
        $session->update([
            'quota_per_shift' => $this->quotaInput,
            'updated_by'      => auth()->id(),
        ]);

        $this->showQuotaModal = false;
        unset($this->session, $this->quotaPerShift);
        session()->flash('message', "Kuota piket Kampus {$this->activeCampus} diperbarui menjadi {$this->quotaInput} orang/shift.");
    }

    public function render()
    {
        return view('livewire.jadwal.klaim-piket-index');
    }
}