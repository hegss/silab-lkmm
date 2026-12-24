<?php

namespace App\Livewire\Jadwal;

use App\Models\AssistantAttendance;
use App\Models\AssistantSchedule;
use App\Models\LabSchedule;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class AbsensiIndex extends Component
{
    use WithPagination;

    // Filter & Pencarian
    public string $search = '';

    public string $campusFilter = '';

    public string $assistantStatusFilter = '';

    public string $lecturerStatusFilter = '';

    public string $monthFilter = '';

    // State Modal Form
    public bool $showModal = false;

    public ?int $editingAttendanceId = null;

    // Properti Form sesuai skema assistant_attendances
    public ?int $assistant_schedule_id = null;

    public string $attendance_date = '';

    public string $start_time = '';

    public string $end_time = '';

    public string $lecturer_attendance = 'hadir';

    public string $assistant_status = 'hadir';

    public string $notes = '';

    // Modal Konfirmasi Hapus
    public ?int $confirmingDeleteId = null;

    public array $lecturerStatuses = AssistantAttendance::LECTURER_STATUSES;

    public array $assistantStatuses = AssistantAttendance::ASSISTANT_STATUSES;

    public function mount(): void
    {
        $this->attendance_date = now()->toDateString();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCampusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedAssistantStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedLecturerStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedMonthFilter(): void
    {
        $this->resetPage();
    }

    public function updatedAssistantScheduleId($value): void
    {
        if (! $value) {
            return;
        }

        $schedule = AssistantSchedule::with('labSchedule')->find((int) $value);
        if ($schedule?->labSchedule) {
            $this->start_time = substr($schedule->labSchedule->start_time, 0, 5);
            $this->end_time = substr($schedule->labSchedule->end_time, 0, 5);
        }
    }

    #[Computed]
    public function previewDayName(): string
    {
        if (! $this->attendance_date) {
            return '-';
        }

        try {
            return LabSchedule::DAYS[Carbon::parse($this->attendance_date)->dayOfWeekIso] ?? '-';
        } catch (\Throwable) {
            return '-';
        }
    }

    #[Computed]
    public function todaySchedules()
    {
        $today = now();
        $todayDate = $today->toDateString();
        $todayIso = $today->dayOfWeekIso;

        return AssistantSchedule::with([
            'labSchedule.lab',
            'attendances' => fn ($q) => $q->whereDate('attendance_date', $todayDate),
        ])
            ->where('assistant_id', auth()->id())
            ->whereHas('labSchedule', function ($q) use ($todayDate, $todayIso) {
                $q->where('status', 'approved')
                    ->where(function ($sub) use ($todayDate, $todayIso) {
                        $sub->where(function ($reg) use ($todayIso) {
                            $reg->where('type', 'regular')
                                ->where('day_of_week', $todayIso);
                        })->orWhere(function ($book) use ($todayDate) {
                            $book->where('type', 'booking')
                                ->whereDate('spesific_date', $todayDate);
                        });
                    });
            })
            ->get()
            ->sortBy(fn ($as) => $as->labSchedule?->start_time)
            ->values();
    }

    #[Computed]
    public function availableSchedules()
    {
        $isAdmin = auth()->user()?->isAdmin();

        return AssistantSchedule::with(['user', 'labSchedule.lab'])
            ->when(! $isAdmin, fn ($q) => $q->where('assistant_id', auth()->id()))
            ->where(function ($q) {
                $q->whereHas('labSchedule', fn ($s) => $s->where('status', 'approved'));
                if ($this->editingAttendanceId && $this->assistant_schedule_id) {
                    $q->orWhere('id', $this->assistant_schedule_id);
                }
            })
            ->get()
            ->sortBy(function ($item) {
                $day = $item->labSchedule?->day_of_week ?? 9;
                $time = $item->labSchedule?->start_time ?? '23:59:59';

                return sprintf('%d-%s-%s', $day, $time, $item->user?->name ?? '');
            })
            ->values();
    }

    private function baseQuery()
    {
        $isAdmin = auth()->user()?->isAdmin();

        return AssistantAttendance::with(['assistantSchedule.user', 'assistantSchedule.labSchedule.lab'])
            ->when(! $isAdmin, function ($q) {
                $q->whereHas('assistantSchedule', fn ($as) => $as->where('assistant_id', auth()->id()));
            })
            ->when($this->monthFilter, function ($q) {
                $parts = explode('-', $this->monthFilter);
                if (count($parts) === 2) {
                    $q->whereYear('attendance_date', (int) $parts[0])
                        ->whereMonth('attendance_date', (int) $parts[1]);
                }
            })
            ->when($this->campusFilter, function ($q) {
                $q->whereHas('assistantSchedule.labSchedule.lab', fn ($l) => $l->where('campus', $this->campusFilter));
            })
            ->when($this->assistantStatusFilter, fn ($q) => $q->where('assistant_status', $this->assistantStatusFilter))
            ->when($this->lecturerStatusFilter, fn ($q) => $q->where('lecturer_attendance', $this->lecturerStatusFilter))
            ->when($this->search, function ($q) {
                $term = '%'.mb_strtolower(trim($this->search)).'%';
                $q->where(function ($wrap) use ($term) {
                    $wrap->whereHas('assistantSchedule.user', function ($u) use ($term) {
                        $u->whereRaw('LOWER(name) LIKE ?', [$term])
                            ->orWhereRaw('LOWER(COALESCE(npm, \'\')) LIKE ?', [$term]);
                    })->orWhereHas('assistantSchedule.labSchedule', function ($ls) use ($term) {
                        $ls->whereRaw('LOWER(course_name) LIKE ?', [$term])
                            ->orWhereRaw('LOWER(class_code) LIKE ?', [$term])
                            ->orWhereRaw('LOWER(lecturer_name) LIKE ?', [$term]);
                    });
                });
            });
    }

    #[Computed]
    public function summary(): array
    {
        $query = $this->baseQuery();

        return [
            'total' => (clone $query)->count(),
            'assistant_hadir' => (clone $query)->where('assistant_status', 'hadir')->count(),
            'assistant_other' => (clone $query)->whereIn('assistant_status', ['izin', 'digantikan'])->count(),
            'lecturer_hadir' => (clone $query)->where('lecturer_attendance', 'hadir')->count(),
        ];
    }

    #[Computed]
    public function attendances()
    {
        return $this->baseQuery()
            ->orderByDesc('attendance_date')
            ->orderByDesc('start_time')
            ->paginate(10);
    }

    public function openCreateModal(?int $assistantScheduleId = null): void
    {
        $this->resetValidation();
        $this->reset(['editingAttendanceId', 'assistant_schedule_id', 'start_time', 'end_time', 'notes']);

        $this->attendance_date = now()->toDateString();
        $this->lecturer_attendance = 'hadir';
        $this->assistant_status = 'hadir';

        if ($assistantScheduleId) {
            $this->assistant_schedule_id = $assistantScheduleId;
            $this->updatedAssistantScheduleId($assistantScheduleId);
        }

        $this->showModal = true;
    }

    public function openEditModal(int $attendanceId): void
    {
        $attendance = AssistantAttendance::with('assistantSchedule')->findOrFail($attendanceId);

        if (! auth()->user()?->isAdmin() && $attendance->assistantSchedule?->assistant_id !== auth()->id()) {
            session()->flash('error', 'Anda tidak memiliki akses untuk mengubah data absensi ini.');

            return;
        }

        $this->resetValidation();
        $this->editingAttendanceId = $attendance->id;
        $this->assistant_schedule_id = $attendance->assistant_schedule_id;
        $this->attendance_date = $attendance->attendance_date->format('Y-m-d');
        $this->start_time = substr($attendance->start_time, 0, 5);
        $this->end_time = substr($attendance->end_time, 0, 5);
        $this->lecturer_attendance = $attendance->lecturer_attendance;
        $this->assistant_status = $attendance->assistant_status;
        $this->notes = $attendance->notes ?? '';

        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetValidation();
    }

    public function saveAttendance(): void
    {
        $validated = $this->validate([
            'assistant_schedule_id' => ['required', 'exists:assistant_schedules,id'],
            'attendance_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'lecturer_attendance' => ['required', Rule::in(array_keys($this->lecturerStatuses))],
            'assistant_status' => ['required', Rule::in(array_keys($this->assistantStatuses))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'assistant_schedule_id.required' => 'Pilih jadwal praktikum yang akan diabsen.',
            'attendance_date.required' => 'Tanggal absensi wajib diisi.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        // Cek kepemilikan jadwal jika bukan Admin
        $schedule = AssistantSchedule::with('labSchedule')->findOrFail($validated['assistant_schedule_id']);
        if (! auth()->user()?->isAdmin() && $schedule->assistant_id !== auth()->id()) {
            session()->flash('error', 'Anda hanya dapat mencatat absensi untuk jadwal milik Anda sendiri.');

            return;
        }

        // Cek constraint unik (assistant_schedule_id + attendance_date)
        $duplicate = AssistantAttendance::where('assistant_schedule_id', $validated['assistant_schedule_id'])
            ->whereDate('attendance_date', $validated['attendance_date'])
            ->when($this->editingAttendanceId, fn ($q) => $q->where('id', '!=', $this->editingAttendanceId))
            ->exists();

        if ($duplicate) {
            $this->addError('attendance_date', 'Absensi untuk jadwal dan tanggal tersebut sudah pernah dicatat.');

            return;
        }

        $validated['notes'] = trim($validated['notes']) !== '' ? trim($validated['notes']) : null;

        if ($this->editingAttendanceId) {
            $existing = AssistantAttendance::with('assistantSchedule')->findOrFail($this->editingAttendanceId);
            if (! auth()->user()?->isAdmin() && $existing->assistantSchedule?->assistant_id !== auth()->id()) {
                session()->flash('error', 'Akses ditolak.');

                return;
            }
            $existing->update($validated);
            session()->flash('message', 'Data absensi praktikum berhasil diperbarui.');
        } else {
            AssistantAttendance::create($validated);
            session()->flash('message', "Absensi {$schedule->labSchedule?->course_name} ({$schedule->labSchedule?->class_code}) berhasil disimpan.");
        }

        $this->closeModal();
    }

    public function deleteAttendance(): void
    {
        if (! $this->confirmingDeleteId) {
            return;
        }

        $attendance = AssistantAttendance::with('assistantSchedule')->findOrFail($this->confirmingDeleteId);
        if (! auth()->user()?->isAdmin() && $attendance->assistantSchedule?->assistant_id !== auth()->id()) {
            $this->confirmingDeleteId = null;
            session()->flash('error', 'Anda tidak memiliki akses untuk menghapus absensi ini.');

            return;
        }

        $attendance->delete();
        $this->confirmingDeleteId = null;
        session()->flash('message', 'Data absensi aslab berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.jadwal.absensi-index');
    }
}
