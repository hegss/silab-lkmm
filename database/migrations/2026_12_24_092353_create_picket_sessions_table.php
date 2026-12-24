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
        Schema::create('picket_sessions', function (Blueprint $table) {
            $table->id();
            $table->date('picket_date');
            $table->enum('campus', ['A', 'B']);
            $table->boolean('is_active')->default(true); // false = piket ditiadakan
            $table->unsignedTinyInteger('quota_per_shift')->default(2);
            $table->string('notes', 255)->nullable(); // alasan jika ditiadakan
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['picket_date', 'campus'], 'unique_picket_session_date_campus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('picket_sessions');
    }
};
