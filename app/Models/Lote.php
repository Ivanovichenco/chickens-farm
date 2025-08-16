<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    
    protected $fillable = [
        'nombre',
        'cantidad_inicial',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    public function alimentos()
    {
        return $this->hasMany(Alimento::class);
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}
