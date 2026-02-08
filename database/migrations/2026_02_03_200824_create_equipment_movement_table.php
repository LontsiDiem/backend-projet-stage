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
        Schema::create('equipment_movement', function (Blueprint $table) {
            $table->foreignId('equipment_id')->constrained();
            $table->foreignId('movements_id')->constrained();
            $table->primary(['equipment_id','movements_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment_movement');
    }
};
