<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alimento extends Model
{
    protected $fillable = [
        'fecha',
        'lote_id',
        'weight',
        'tipo_alimento',
        'consumed_food',
        'observaciones',
    ];

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }
}
