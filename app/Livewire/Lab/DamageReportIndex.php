<?php

namespace App\Livewire\Lab;

use App\Models\Computer;
use App\Models\DamageReport;
use App\Models\Lab;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class DamageReportIndex extends Component
{
    use WithFileUploads, WithPagination;

    // Filter & Pencarian
    public string $search = '';

    public string $statusFilter = '';

    public string $categoryFilter = '';

    // State Modal
    public bool $showCreateModal = false;

    public ?int $selectedReportId = null;

    // Form Buat Laporan Baru
    public ?int $selectedLabId = null;

    public ?int $computer_id = null;

    public string $category = 'hardware';

    public string $description = '';

    public $photo = null;

    // Form Penanganan Laporan (Admin / Aslab)
    public string $handleStatus = 'in_progress';

    public string $resolution_notes = '';

    public bool $syncComputerStatus = true;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedLabId(): void
    {
        $this->computer_id = null;
    }

    #[Computed]
    public function summary(): array
    {
        return [
            'total' => DamageReport::count(),
            'pending' => DamageReport::where('status', 'pending')->count(),
            'in_progress' => DamageReport::where('status', 'in_progress')->count(),
            'resolved' => DamageReport::where('status', 'resolved')->count(),
        ];
    }

    #[Computed]
    public function labs()
    {
        return Lab::orderBy('code')->get(['id', 'code', 'name']);
    }

    #[Computed]
    public function computersInSelectedLab()
    {
        if (! $this->selectedLabId) {
            return collect();
        }

        return Computer::where('lab_id', $this->selectedLabId)
            ->orderBy('seat_number')
            ->get(['id', 'seat_number', 'pc_code', 'status']);
    }

    #[Computed]
    public function reports()
    {
        return DamageReport::with(['computer.lab', 'reporter', 'handler'])
            ->when($this->search, function ($query) {
                $term = '%'.trim($this->search).'%';
                $query->where(function ($q) use ($term) {
                    $q->where('ticket_number', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhereHas('computer', fn ($c) => $c->where('pc_code', 'like', $term));
                });
            })
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->categoryFilter, fn ($q) => $q->where('category', $this->categoryFilter))
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function selectedReport(): ?DamageReport
    {
        if (! $this->selectedReportId) {
            return null;
        }

        return DamageReport::with(['computer.lab', 'reporter', 'handler'])->find($this->selectedReportId);
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->reset(['selectedLabId', 'computer_id', 'description', 'photo']);
        $this->category = 'hardware';
        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->resetValidation();
        $this->reset(['selectedLabId', 'computer_id', 'description', 'photo']);
    }

    public function saveReport(): void
    {
        $validated = $this->validate([
            'computer_id' => ['required', 'exists:computers,id'],
            'category' => ['required', Rule::in(['hardware', 'software', 'network', 'peripheral'])],
            'description' => ['required', 'string', 'min:10'],
            // Batas upload bisa dinaikkan ke 5MB karena akan otomatis dikompres sebelum masuk Supabase
            'photo' => ['nullable', 'image', 'max:5120'],
        ], [
            'computer_id.required' => 'Pilih unit PC yang bermasalah.',
            'description.min' => 'Deskripsi keluhan minimal 10 karakter.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $computer = Computer::with('lab')->findOrFail($validated['computer_id']);
        $ticketNumber = 'TKT-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        $photoPath = null;

        if ($this->photo) {
            $labSlug = Str::slug($computer->lab?->code ?? 'umum');
            $pcSlug = Str::slug($computer->pc_code);

            $folderPath = sprintf(
                'damage-reports/%s/%s/%s',
                now()->format('Y'),
                now()->format('m'),
                $labSlug
            );

            $fileName = sprintf(
                '%s_%s_%s.webp',
                $ticketNumber,
                $pcSlug,
                now()->timestamp
            );

            $fullPath = "{$folderPath}/{$fileName}";

            // Kompres & resize menggunakan GD bawaan PHP
            $rawContents = $this->photo->get();
            $sourceImage = imagecreatefromstring($rawContents);

            if ($sourceImage !== false) {
                $origWidth = imagesx($sourceImage);
                $origHeight = imagesy($sourceImage);

                // Kecilkan jika lebar lebih dari 1280px
                if ($origWidth > 1280) {
                    $newWidth = 1280;
                    $newHeight = (int) round(($origHeight / $origWidth) * $newWidth);
                    $resized = imagescale($sourceImage, $newWidth, $newHeight, IMG_BICUBIC);
                    imagedestroy($sourceImage);
                    $sourceImage = $resized;
                }

                // Konversi ke WebP kualitas 75% di memori
                ob_start();
                imagewebp($sourceImage, null, 75);
                $webpData = ob_get_clean();
                imagedestroy($sourceImage);

                // Upload ke Supabase Storage
                Storage::disk('supabase')->put($fullPath, $webpData);
            } else {
                // Fallback jika format gambar tidak didukung GD
                $fullPath = $this->photo->storeAs($folderPath, $fileName, 'supabase');
            }

            // Hapus file sementara Livewire
            $this->photo->delete();

            $photoPath = $fullPath;
        }

        DamageReport::create([
            'ticket_number' => $ticketNumber,
            'computer_id' => $computer->id,
            'reporter_id' => auth()->id(),
            'category' => $validated['category'],
            'description' => $validated['description'],
            'photo_path' => $photoPath,
            'status' => 'pending',
        ]);

        session()->flash('message', "Laporan {$ticketNumber} berhasil dikirim dan menunggu penanganan.");
        $this->closeCreateModal();
    }

    public function openDetailModal(int $reportId): void
    {
        $report = DamageReport::findOrFail($reportId);
        $this->selectedReportId = $report->id;
        $this->handleStatus = $report->status;
        $this->resolution_notes = $report->resolution_notes ?? '';
        $this->syncComputerStatus = true;
        $this->resetValidation();
    }

    public function closeDetailModal(): void
    {
        $this->selectedReportId = null;
        $this->resetValidation();
    }

    public function updateReport(): void
    {
        $report = DamageReport::with('computer')->findOrFail($this->selectedReportId);

        $validated = $this->validate([
            'handleStatus' => ['required', Rule::in(['pending', 'in_progress', 'resolved', 'unrepairable'])],
            'resolution_notes' => ['nullable', 'string'],
        ]);

        $isFinished = in_array($validated['handleStatus'], ['resolved', 'unrepairable']);

        $report->update([
            'status' => $validated['handleStatus'],
            'handled_by' => auth()->id(),
            'resolution_notes' => $validated['resolution_notes'] ?: null,
            'resolved_at' => $isFinished ? now() : null,
        ]);

        if ($this->syncComputerStatus && $report->computer) {
            $pcStatus = match ($validated['handleStatus']) {
                'in_progress' => 'maintenance',
                'resolved' => 'normal',
                'unrepairable' => 'broken',
                default => $report->computer->status,
            };
            $report->computer->update(['status' => $pcStatus]);
        }

        session()->flash('message', "Status tiket {$report->ticket_number} berhasil diperbarui.");
        $this->closeDetailModal();
    }

    public function render()
    {
        return view('livewire.lab.damage-report');
    }
}
