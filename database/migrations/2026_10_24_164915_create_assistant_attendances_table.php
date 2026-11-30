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
        Schema::create('assistant_attendances', function (Blueprint $table) {
            $table->id();
            // Relasi ini otomatis membawa data: nama_asisten, npm, mata_kuliah, kelas, ruangan, nama_dosen
            $table->foreignId('assistant_schedule_id')->constrained('assistant_schedules')->cascadeOnDelete();
            
            $table->date('attendance_date'); // Hari & Tanggal (Hari di-generate otomatis dari tanggal ini)
            $table->time('start_time');
            $table->time('end_time');

            // Kehadiran dosen dikelas
            $table->enum('lecturer_attendance', ['hadir', 'tidak_hadir', 'izin'])->default('hadir');
            // Kehadiran asisten
            $table->enum('assistant_status', ['hadir', 'izin', 'digantikan'])->default('hadir');
            $table->text('notes')->nullable(); // Catatan tambahan / kondisi praktikum

            // Mencegah input ganda di tanggal dan jadwal yang sama
            $table->unique(['assistant_schedule_id', 'attendance_date'], 'unique_aslab_attendance');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assistant_attendances');
    }
};
