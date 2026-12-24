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
            $table->foreignId('picket_session_id')->constrained('picket_sessions')->cascadeOnDelete();
            $table->foreignId('assistant_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('shift'); // 1, 2, atau 3
            $table->timestamps();

            // Mencegah 1 asisten menginput piket ganda di tanggal dan shift yang sama
            $table->unique(['picket_session_id', 'assistant_id', 'shift'], 'unique_assistant_picket_slot');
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
