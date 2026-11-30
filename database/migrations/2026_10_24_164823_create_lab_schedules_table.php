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
        Schema::create('lab_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_id')->constrained('labs')->cascadeOnDelete();
            // $table->foreignId('lecturer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('lecturer_name'); // dosen pengampu atau peminjam

            $table->string('course_name'); // nama matkul praktikum
            $table->string('class_code', 30); // kode kelas
            $table->enum('type', ['regular', 'booking'])->default('regular'); // regular (sesuai jadwal), booking (pergantian jadwal)

            // Untuk jadwal reguler mingguan (1 = Senin, ..., 7 = Minggu)
            $table->unsignedTinyInteger('day_of_week')->nullable();
            // Untuk peminjaman hari tertentu
            $table->date('spesific_date')->nullable();

            $table->time('start_time');
            $table->time('end_time');

            $table->string('semester', 30)->default('Ganjil 2026/2027');
            $table->unsignedTinyInteger('assistant_quota')->default(1); // maksimal asisten yang bisa ambil jadwal ini
            $table->enum('status', ['approved', 'pending', 'rejected'])->default('approved');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_schedules');
    }
};
