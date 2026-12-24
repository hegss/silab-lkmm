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
        Schema::create('picket_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assistant_picket_id')->constrained('assistant_pickets')->cascadeOnDelete();
            $table->time('check_in_time')->nullable(); // null jika izin/digantikan
            $table->time('check_out_time')->nullable();
            $table->enum('status', ['hadir', 'izin', 'digantikan'])->default('hadir');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique('assistant_picket_id', 'unique_picket_attendance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('picket_attendances');
    }
};
