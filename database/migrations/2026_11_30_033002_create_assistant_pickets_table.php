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
        Schema::create('assistant_pickets', function (Blueprint $table) {
            $table->id();
            $table->enum('campus_loc', ['Kampus A', 'Kampus B'])->default('Kampus A');
            // Relasi ke users (otomatis membawa nama_asisten & npm)
            $table->foreignId('assistant_id')->constrained('users')->cascadeOnDelete();
            // Keterangan piket dimana
            $table->foreignId('lab_id')->constrained('labs')->cascadeOnDelete();

            $table->date('picket_date'); // Hari dan tanggal
            $table->enum('shift', ['shift_1', 'shift_2', 'shift_3']); // terbagi menjadi 3 shift
            $table->time('start_time');
            $table->time('end_time');

            // Kehadiran piket
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('hadir');
            $table->text('notes')->nullable(); // Keterangan tambahan kegiatan piket (opsional)
            $table->timestamps();

            // Mencegah 1 asisten menginput piket ganda di tanggal dan shift yang sama
            $table->unique(['assistant_id', 'picket_date', 'shift'], 'unique_picket_per_shift');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assistant_pickets');
    }
};
