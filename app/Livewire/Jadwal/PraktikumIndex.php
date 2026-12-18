<?php

namespace App\Livewire\Jadwal;

use App\Models\AssistantSchedule;
use App\Models\Lab;
use App\Models\LabSchedule;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class PraktikumIndex extends Component
{
    use WithPagination;

    // Filter & Pencarian
    public string $search = '';

    public string $labFilter = '';

    public string $dayFilter = '';

    public string $typeFilter = '';

    // State Modal Form Jadwal (Admin)
    public bool $showScheduleModal = false;

    public ?int $editingScheduleId = null;

    // Properti Form Sesuai Skema lab_schedules
    public ?int $lab_id = null;

    public string $lecturer_name = '';

    public string $course_name = '';

    public string $class_code = '';

    public string $type = 'regular';

    public ?int $day_of_week = 1;

    public ?string $spesific_date = null;

    public string $start_time = '08:00';

    public string $end_time = '10:30';

    public string $semester = 'Ganjil 2026/2027';

    public int $assistant_quota = 1;

    public string $status = 'approved';

    // Modal Konfirmasi Hapus
    public ?int $confirmingDeleteId = null;

    public array $days = LabSchedule::DAYS;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedLabFilter(): void
    {
        $this->resetPage();
    }

    public function updatedDayFilter(): void
    {
        $this->resetPage();
    }

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function summary(): array
    {
        $approvedQuery = LabSchedule::where('status', 'approved');
        $totalApproved = (clone $approvedQuery)->count();
        $claimedCount = (clone $approvedQuery)->has('assistantSchedules')->count();

        return [
            'total' => $totalApproved,
            'claimed' => $claimedCount,
            'unclaimed' => max(0, $totalApproved - $claimedCount),
            'my_claims' => AssistantSchedule::where('assistant_id', auth()->id())->count(),
        ];
    }

    #[Computed]
    public function labs()
    {
        return Lab::orderBy('code')->get(['id', 'code', 'name']);
    }

    #[Computed]
    public function schedules()
    {
        return LabSchedule::with(['lab', 'assistantSchedules.assistant'])
            ->when($this->search, function ($query) {
                $term = '%'.trim($this->search).'%';
                $query->where(function ($q) use ($term) {
                    $q->where('course_name', 'like', $term)
                        ->orWhere('class_code', 'like', $term)
                        ->orWhere('lecturer_name', 'like', $term)
                        ->orWhere('semester', 'like', $term);
                });
            })
            ->when($this->labFilter, fn ($q) => $q->where('lab_id', $this->labFilter))
            ->when($this->dayFilter, fn ($q) => $q->where('day_of_week', (int) $this->dayFilter))
            ->when($this->typeFilter, fn ($q) => $q->where('type', $this->typeFilter))
            ->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'approved' THEN 2 ELSE 3 END")
            ->orderBy('day_of_week')
            ->orderBy('spesific_date')
            ->orderBy('start_time')
            ->paginate(10);
    }

    // --- AKSI KLAIM JADWAL OLEH ASISTEN ---

    public function claimSchedule(int $scheduleId): void
    {
        $userId = auth()->id();
        $schedule = LabSchedule::with('assistantSchedules')->findOrFail($scheduleId);

        if ($schedule->status !== 'approved') {
            session()->flash('error', 'Hanya jadwal berstatus Disetujui (Approved) yang dapat diklaim.');

            return;
        }

        if ($schedule->assistantSchedules->contains('assistant_id', $userId)) {
            session()->flash('error', 'Anda sudah terdaftar pada jadwal praktikum ini.');

            return;
        }

        if ($schedule->assistantSchedules->count() >= $schedule->assistant_quota) {
            session()->flash('error', 'Kuota asisten untuk jadwal ini sudah penuh.');

            return;
        }

        // Cek bentrok jadwal berdasarkan day_of_week / spesific_date dan jam
        $hasConflict = AssistantSchedule::where('assistant_id', $userId)
            ->whereHas('labSchedule', function ($q) use ($schedule) {
                $q->where('status', 'approved')
                    ->where('start_time', '<', $schedule->end_time)
                    ->where('end_time', '>', $schedule->start_time)
                    ->where(function ($sub) use ($schedule) {
                        if ($schedule->type === 'regular') {
                            $sub->where('day_of_week', $schedule->day_of_week);
                        } else {
                            $sub->where('spesific_date', $schedule->spesific_date)
                                ->orWhere(function ($reg) use ($schedule) {
                                    $reg->where('type', 'regular')
                                        ->where('day_of_week', $schedule->day_of_week);
                                });
                        }
                    });
            })
            ->exists();

        if ($hasConflict) {
            session()->flash('error', "Jadwal bentrok! Anda sudah memiliki penugasan lain di hari {$schedule->day_name} pada jam tersebut.");

            return;
        }

        AssistantSchedule::create([
            'lab_schedule_id' => $schedule->id,
            'assistant_id' => $userId,
        ]);

        session()->flash('message', "Berhasil mengklaim jadwal {$schedule->course_name} ({$schedule->class_code}).");
    }

    public function cancelClaim(int $scheduleId): void
    {
        AssistantSchedule::where('lab_schedule_id', $scheduleId)
            ->where('assistant_id', auth()->id())
            ->delete();

        session()->flash('message', 'Klaim jadwal praktikum berhasil dibatalkan.');
    }

    public function removeAssistant(int $assistantScheduleId): void
    {
        if (! auth()->user()?->isAdmin()) {
            return;
        }

        AssistantSchedule::findOrFail($assistantScheduleId)->delete();
        session()->flash('message', 'Asisten berhasil dikeluarkan dari jadwal tersebut.');
    }

    // --- AKSI CRUD & APPROVAL JADWAL OLEH ADMIN ---

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->reset(['editingScheduleId', 'lab_id', 'lecturer_name', 'course_name', 'class_code', 'spesific_date']);
        $this->type = 'regular';
        $this->day_of_week = 1;
        $this->start_time = '08:00';
        $this->end_time = '10:30';
        $this->semester = 'Ganjil 2026/2027';
        $this->assistant_quota = 1;
        $this->status = 'approved';
        $this->showScheduleModal = true;
    }

    public function openEditModal(int $scheduleId): void
    {
        $this->resetValidation();
        $schedule = LabSchedule::findOrFail($scheduleId);

        $this->editingScheduleId = $schedule->id;
        $this->lab_id = $schedule->lab_id;
        $this->lecturer_name = $schedule->lecturer_name;
        $this->course_name = $schedule->course_name;
        $this->class_code = $schedule->class_code;
        $this->type = $schedule->type;
        $this->day_of_week = $schedule->day_of_week ?? 1;
        $this->spesific_date = $schedule->spesific_date?->format('Y-m-d');
        $this->start_time = substr($schedule->start_time, 0, 5);
        $this->end_time = substr($schedule->end_time, 0, 5);
        $this->semester = $schedule->semester;
        $this->assistant_quota = $schedule->assistant_quota;
        $this->status = $schedule->status;

        $this->showScheduleModal = true;
    }

    public function closeScheduleModal(): void
    {
        $this->showScheduleModal = false;
        $this->resetValidation();
    }

    public function saveSchedule(): void
    {
        if (! auth()->user()?->isAdmin()) {
            return;
        }

        $validated = $this->validate([
            'lab_id' => ['required', 'exists:labs,id'],
            'lecturer_name' => ['required', 'string', 'max:255'],
            'course_name' => ['required', 'string', 'max:255'],
            'class_code' => ['required', 'string', 'max:30'],
            'type' => ['required', Rule::in(['regular', 'booking'])],
            'day_of_week' => ['required_if:type,regular', 'nullable', 'integer', 'between:1,7'],
            'spesific_date' => ['required_if:type,booking', 'nullable', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'semester' => ['required', 'string', 'max:30'],
            'assistant_quota' => ['required', 'integer', 'min:1', 'max:10'],
            'status' => ['required', Rule::in(['approved', 'pending', 'rejected'])],
        ], [
            'lab_id.required' => 'Pilih ruangan laboratorium.',
            'class_code.max' => 'Kode kelas maksimal 30 karakter.',
            'day_of_week.required_if' => 'Pilih hari untuk jadwal reguler.',
            'spesific_date.required_if' => 'Pilih tanggal untuk jadwal booking/pengganti.',
            'end_time.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        // Sinkronkan day_of_week & spesific_date sesuai tipe jadwal
        if ($validated['type'] === 'booking') {
            $validated['day_of_week'] = Carbon::parse($validated['spesific_date'])->dayOfWeekIso;
        } else {
            $validated['spesific_date'] = null;
        }

        $validated['class_code'] = strtoupper(trim($validated['class_code']));

        // Cek bentrok penggunaan ruangan lab
        $roomConflict = LabSchedule::where('lab_id', $validated['lab_id'])
            ->where('status', '!=', 'rejected')
            ->when($this->editingScheduleId, fn ($q) => $q->where('id', '!=', $this->editingScheduleId))
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->where(function ($q) use ($validated) {
                if ($validated['type'] === 'regular') {
                    $q->where('day_of_week', $validated['day_of_week']);
                } else {
                    $q->where('spesific_date', $validated['spesific_date'])
                        ->orWhere(function ($reg) use ($validated) {
                            $reg->where('type', 'regular')
                                ->where('day_of_week', $validated['day_of_week']);
                        });
                }
            })
            ->exists();

        if ($roomConflict) {
            $this->addError('start_time', 'Ruangan lab sudah digunakan pada waktu tersebut.');

            return;
        }

        if ($this->editingScheduleId) {
            LabSchedule::findOrFail($this->editingScheduleId)->update($validated);
            session()->flash('message', "Jadwal {$validated['course_name']} ({$validated['class_code']}) berhasil diperbarui.");
        } else {
            LabSchedule::create($validated);
            session()->flash('message', "Jadwal {$validated['course_name']} ({$validated['class_code']}) berhasil ditambahkan.");
        }

        $this->closeScheduleModal();
    }

    public function updateScheduleStatus(int $scheduleId, string $newStatus): void
    {
        if (! auth()->user()?->isAdmin() || ! in_array($newStatus, ['approved', 'pending', 'rejected'])) {
            return;
        }

        LabSchedule::findOrFail($scheduleId)->update(['status' => $newStatus]);
        session()->flash('message', 'Status persetujuan jadwal berhasil diperbarui.');
    }

    public function deleteSchedule(): void
    {
        if (! auth()->user()?->isAdmin() || ! $this->confirmingDeleteId) {
            return;
        }

        LabSchedule::findOrFail($this->confirmingDeleteId)->delete();
        $this->confirmingDeleteId = null;
        session()->flash('message', 'Jadwal praktikum berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.jadwal.praktikum-index');
    }
}
