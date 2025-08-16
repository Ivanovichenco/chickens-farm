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
        Schema::create('compras', function (Blueprint $table) {
    $table->id();
    $table->date('fecha_compra');
    $table->string('proveedor');
    $table->string('concepto')
        ->comment('Descripción de lo comprado (pollos, alimentos, insumos, etc.)');
    $table->enum('tipo_compra', ['pollos', 'alimento', 'insumos', 'equipos', 'otros'])
        ->comment('Categorización del tipo de compra realizada');
    $table->decimal('cantidad', 10, 2)
        ->comment('Cantidad comprada (puede ser unidades, kg, litros según el caso)');
    $table->string('unidad_medida')
        ->default('kg')
        ->comment('Unidad de medida de la cantidad (kg, unidades, litros, etc.)');
    $table->decimal('precio_unitario', 10, 2)
        ->comment('Precio por unidad de medida');
    $table->decimal('total_compra', 12, 2)
        ->comment('Total de la compra (cantidad × precio_unitario)');
    $table->foreignId('lote_id')
        ->nullable()
        ->constrained('lotes')
        ->onDelete('set null')
        ->comment('Relación con lote si la compra está asociada a uno específico');
    $table->string('factura')
        ->nullable()
        ->comment('Número de factura o comprobante');
    $table->string('observaciones')
        ->nullable()
        ->comment('Notas adicionales sobre la compra');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
