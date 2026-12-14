<?php

namespace App\Livewire\Lab;

use App\Models\Computer;
use App\Models\Lab;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class LabManager extends Component
{
    public ?int $selectedLabId = null;

    public ?int $selectedComputerId = null;

    // Form tambah ruangan lab baru
    public string $lab_code = '';

    public string $lab_name = '';

    public string $room_location = '';

    public int $capacity = 20;

    public string $lab_status = 'active';

    public string $lab_description = '';

    public bool $showAddLabForm = false;

    // Form tambah unit PC baru
    public int $seat_number = 1;

    public string $pc_code = '';

    public string $processor = 'Intel Core i5-12400';

    public string $ram = '16GB DDR4';

    public string $storage = '512GB NVMe SSD';

    public string $os = 'Windows 11 Pro';

    public string $pc_status = 'normal';

    public bool $showAddPcForm = false;

    // Form edit unit PC
    public ?int $editingComputerId = null;

    public string $gpu = '';

    public string $notes = '';

    public function mount(): void
    {
        $firstLab = Lab::orderBy('id')->first();
        if ($firstLab) {
            $this->selectedLabId = $firstLab->id;
            $this->prepareNextSeatDefaults();
        }
    }

    public function selectLab(int $labId): void
    {
        $this->selectedLabId = $labId;
        $this->selectedComputerId = null;
        $this->showAddPcForm = false;
        $this->prepareNextSeatDefaults();
    }

    public function selectComputer(int $computerId): void
    {
        $this->selectedComputerId = $this->selectedComputerId === $computerId ? null : $computerId;
    }

    public function prepareNextSeatDefaults(): void
    {
        if (! $this->selectedLabId) {
            return;
        }

        $maxSeat = Computer::where('lab_id', $this->selectedLabId)->max('seat_number') ?? 0;
        $this->seat_number = $maxSeat + 1;

        $lab = Lab::find($this->selectedLabId);
        $cleanCode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $lab?->code ?? 'LAB'));
        $this->pc_code = $cleanCode.'-PC'.str_pad((string) $this->seat_number, 2, '0', STR_PAD_LEFT);
    }

    public function saveLab(): void
    {
        $validated = $this->validate([
            'lab_code' => 'required|string|max:20|unique:labs,code',
            'lab_name' => 'required|string|max:120',
            'room_location' => 'required|string|max:120',
            'capacity' => 'required|integer|min:1|max:200',
            'lab_status' => 'required|in:active,maintenance,closed',
            'lab_description' => 'nullable|string|max:500',
        ]);

        $lab = Lab::create([
            'code' => strtoupper(trim($validated['lab_code'])),
            'name' => trim($validated['lab_name']),
            'room_location' => trim($validated['room_location']),
            'capacity' => $validated['capacity'],
            'status' => $validated['lab_status'],
            'description' => $validated['lab_description'] ?: null,
        ]);

        $this->reset(['lab_code', 'lab_name', 'room_location', 'capacity', 'lab_status', 'lab_description', 'showAddLabForm']);
        $this->capacity = 20;
        $this->lab_status = 'active';
        $this->selectedLabId = $lab->id;
        $this->selectedComputerId = null;
        $this->prepareNextSeatDefaults();

        session()->flash('message', 'Ruangan lab baru berhasil ditambahkan.');
    }

    public function saveComputer(): void
    {
        if (! $this->activeLab) {
            return;
        }

        $validated = $this->validate([
            'seat_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('computers', 'seat_number')
                    ->where('lab_id', $this->activeLab->id)
                    ->ignore($this->editingComputerId),
            ],
            'pc_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('computers', 'pc_code')->ignore($this->editingComputerId),
            ],
            'processor' => ['nullable', 'string', 'max:255'],
            'ram' => ['nullable', 'string', 'max:50'],
            'storage' => ['nullable', 'string', 'max:100'],
            'gpu' => ['nullable', 'string', 'max:100'],
            'os' => ['nullable', 'string', 'max:100'],
            'pc_status' => ['required', Rule::in(['normal', 'maintenance', 'broken'])],
            'notes' => ['nullable', 'string'],
        ]);

        $payload = [
            'lab_id' => $this->activeLab->id,
            'seat_number' => $validated['seat_number'],
            'pc_code' => strtoupper(trim($validated['pc_code'])),
            'processor' => $validated['processor'] ?: null,
            'ram' => $validated['ram'] ?: null,
            'storage' => $validated['storage'] ?: null,
            'gpu' => $validated['gpu'] ?: null,
            'os' => $validated['os'] ?: null,
            'status' => $validated['pc_status'],
            'notes' => $validated['notes'] ?: null,
        ];

        if ($this->editingComputerId) {
            Computer::findOrFail($this->editingComputerId)->update($payload);
            session()->flash('message', "Data unit PC {$payload['pc_code']} berhasil diperbarui.");
        } else {
            Computer::create($payload);
            session()->flash('message', "Unit PC {$payload['pc_code']} berhasil ditambahkan ke {$this->activeLab->name}.");
        }

        $this->cancelPcForm();
    }

    public function updateComputerStatus(int $computerId, string $newStatus): void
    {
        if (! in_array($newStatus, ['normal', 'maintenance', 'broken'], true)) {
            return;
        }

        DB::transaction(function () use ($computerId, $newStatus) {
            $computer = Computer::findOrFail($computerId);
            $computer->update(['status' => $newStatus]);
        });

        session()->flash('message', 'Status unit PC berhasil diperbarui.');
    }

    #[Computed]
    public function labs()
    {
        return Lab::withCount('computers')->orderBy('id')->get();
    }

    #[Computed]
    public function activeLab(): ?Lab
    {
        if (! $this->selectedLabId) {
            return null;
        }

        return Lab::with(['computers' => fn ($q) => $q->orderBy('seat_number')])->find($this->selectedLabId);
    }

    #[Computed]
    public function selectedComputer(): ?Computer
    {
        if (! $this->selectedComputerId) {
            return null;
        }

        return Computer::with(['lab', 'damageReports' => fn ($q) => $q->latest()->take(3)])
            ->find($this->selectedComputerId);
    }

    public function openCreatePcForm(): void
    {
        $this->resetValidation();
        $this->reset(['editingComputerId', 'seat_number', 'pc_code', 'processor', 'ram', 'storage', 'gpu', 'os', 'notes']);
        $this->pc_status = 'normal';
        $this->showAddPcForm = true;
    }

    public function openEditPcForm(int $computerId): void
    {
        $this->resetValidation();
        $pc = Computer::findOrFail($computerId);

        $this->editingComputerId = $pc->id;
        $this->seat_number = $pc->seat_number;
        $this->pc_code = $pc->pc_code;
        $this->processor = $pc->processor ?? '';
        $this->ram = $pc->ram ?? '';
        $this->storage = $pc->storage ?? '';
        $this->gpu = $pc->gpu ?? '';
        $this->os = $pc->os ?? '';
        $this->pc_status = $pc->status;
        $this->notes = $pc->notes ?? '';

        $this->showAddPcForm = true;
    }

    public function cancelPcForm(): void
    {
        $this->showAddPcForm = false;
        $this->resetValidation();
        $this->reset(['editingComputerId', 'seat_number', 'pc_code', 'processor', 'ram', 'storage', 'gpu', 'os', 'notes']);
        $this->pc_status = 'normal';
    }

    public function render()
    {
        return view('livewire.lab.lab-manager');
    }
}
