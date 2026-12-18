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
        Schema::create('labs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->enum('campus_loc', ['Kampus A', 'Kampus B'])
                ->default('Kampus A');
            $table->string('name');
            $table->string('room_location');
            $table->unsignedInteger('capacity')->default(40);
            $table->enum('status', ['active', 'maintenance', 'closed'])
                ->default('active');
            $table->text('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('labs');
    }
};
