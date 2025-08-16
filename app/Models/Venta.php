<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = [
        'fecha',
        'lote_id',
        'cantidad_vendida',
        'precio_unitario',
        'total_venta',
        'observaciones',
    ];

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }
}
