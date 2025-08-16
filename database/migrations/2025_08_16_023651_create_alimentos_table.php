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
        Schema::create('alimentos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->foreignId('lote_id')
                ->constrained('lotes')
                ->onDelete('cascade');
            $table->integer('weight')
                ->comment('Weight of the food in kilograms');
            $table->string('tipo_alimento')
                ->comment('Type of food used in the lot');
            $table->integer('consumed_food')
                ->default(0)
                ->comment('Amount of food consumed in the lot');
            $table->string('observaciones');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alimentos');
    }
};
