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
        Schema::create('assistant_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_schedule_id')->constrained('lab_schedules')->cascadeOnDelete();
            $table->foreignId('assistant_id')->constrained('users')->cascadeOnDelete();
            $table->enum('role_in_class', ['assistant', 'piket'])->default('assistant'); // posisi asisten di dalam sesi praktikum

            // mecegah 1 asisten mengklaim jadwal kelas yang sama lebih dari 1 kali
            $table->unique(['lab_schedule_id', 'assistant_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assistant_schedules');
    }
};
