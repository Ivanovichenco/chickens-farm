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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->foreignId('lote_id')
                ->constrained('lotes')
                ->onDelete('cascade');
            $table->integer('cantidad_vendida')
                ->comment('Number of chickens sold from the lot');
            $table->float('Peso')
                ->comment('Average weight of the chickens sold in kilograms');
            $table->decimal('precio_unitario', 8, 2)
                ->comment('Unit price of each chicken sold');
            $table->decimal('total_venta', 10, 2)
                ->comment('Total sale amount for the lot');
            $table->string('observaciones')
                ->nullable()
                ->comment('Additional observations regarding the sale');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
