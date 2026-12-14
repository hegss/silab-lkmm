<?php

namespace App\Livewire\Lab;

use App\Models\Lab;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class LabIndex extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public string $search = '';

    public string $statusFilter = '';

    public bool $showForm = false;

    public ?int $editingLabId = null;

    public ?int $confirmingDeleteId = null;

    // Field Form Ruangan Lab
    public string $code = '';

    public string $name = '';

    public string $room_location = '';

    public int $capacity = 20;

    public string $status = 'active';

    public string $description = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateForm(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEditForm(int $labId): void
    {
        $lab = Lab::findOrFail($labId);

        $this->resetValidation();
        $this->editingLabId = $lab->id;
        $this->code = $lab->code;
        $this->name = $lab->name;
        $this->room_location = $lab->room_location;
        $this->capacity = $lab->capacity;
        $this->status = $lab->status;
        $this->description = $lab->description ?? '';
        $this->showForm = true;
    }

    public function cancelForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('labs', 'code')->ignore($this->editingLabId),
            ],
            'name' => ['required', 'string', 'max:120'],
            'room_location' => ['required', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:1', 'max:300'],
            'status' => ['required', 'in:active,maintenance,closed'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $payload = [
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'room_location' => trim($validated['room_location']),
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
            'description' => $validated['description'] ? trim($validated['description']) : null,
        ];

        if ($this->editingLabId) {
            Lab::findOrFail($this->editingLabId)->update($payload);
            session()->flash('message', 'Data ruangan lab berhasil diperbarui.');
        } else {
            Lab::create($payload);
            session()->flash('message', 'Ruangan lab baru berhasil ditambahkan.');
        }

        $this->resetForm();
        $this->showForm = false;
    }

    public function confirmDelete(int $labId): void
    {
        $this->confirmingDeleteId = $labId;
    }

    public function deleteLab(): void
    {
        if (! $this->confirmingDeleteId) {
            return;
        }

        $lab = Lab::findOrFail($this->confirmingDeleteId);
        $labName = $lab->name;
        $lab->delete();

        if ($this->editingLabId === $this->confirmingDeleteId) {
            $this->cancelForm();
        }

        $this->confirmingDeleteId = null;
        session()->flash('message', "Ruangan lab \"{$labName}\" berhasil dihapus.");
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->editingLabId = null;
        $this->code = '';
        $this->name = '';
        $this->room_location = '';
        $this->capacity = 20;
        $this->status = 'active';
        $this->description = '';
    }

    #[Computed]
    public function labs()
    {
        return Lab::query()
            ->withCount('computers')
            ->when($this->search !== '', function ($query) {
                $term = '%'.trim($this->search).'%';
                $query->where(function ($q) use ($term) {
                    $q->where('code', 'like', $term)
                        ->orWhere('name', 'like', $term)
                        ->orWhere('room_location', 'like', $term);
                });
            })
            ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
            ->orderBy('id')
            ->paginate(8);
    }

    #[Computed]
    public function summary()
    {
        return [
            'total' => Lab::count(),
            'active' => Lab::where('status', 'active')->count(),
            'maintenance' => Lab::where('status', 'maintenance')->count(),
            'total_capacity' => (int) Lab::sum('capacity'),
        ];
    }

    public function render()
    {
        return view('livewire.lab.lab-index');
    }
}
