<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    /**
     * The attributes that are mass assignable.
     * 
     * $table->date('fecha_compra');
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
     *
     * @var array
     */
        
    protected $fillable = [
        'fecha_compra',
        'proveedor',
        'concepto',
        'tipo_compra',
        'cantidad',
        'unidad_medida',
        'precio_unitario',
        'total_compra',
        'lote_id',
        'factura',
        'observaciones',
    ];

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }

}
