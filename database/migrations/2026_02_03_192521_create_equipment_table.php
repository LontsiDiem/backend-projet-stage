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
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('destination');
            $table->string('code_interne');
            $table->string('numero_serie');
            $table->string('categorie');
            $table->string('marque');
            $table->string('modele');
            $table->string('localisation');
            $table->date('date_acquisition');
            $table->string('garantie');
            $table->string('etat');
            $table->decimal('prix_achat');
            $table->foreignId('suppliers_id')->constrained();
            $table->foreignId('stocks_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
