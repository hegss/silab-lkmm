<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('damage_reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 30)->unique();
            $table->foreignId('computer_id')->constrained('computers')->cascadeOnDelete();

            // relasi ke table user (pelapor dan asisten yang menangani)
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('category', ['hardware', 'software', 'network', 'peripheral']); // peripheral mouse/keyboard/monitor
            $table->text('description'); // keluhan kerusakan
            $table->string('photo_path')->nullable(); // bukti foto kerusakan
            $table->enum('status', ['pending', 'in_progress', 'resolved', 'unrepairable'])->default('pending');
            $table->text('resolution_notes')->nullable(); // catatan perbaikan
            $table->timestamp('resolved_at')->nullable(); // waktu selesai diperbaiki
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damage_reports');
    }
};
