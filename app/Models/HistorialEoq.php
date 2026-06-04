<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialEoq extends Model
{
    protected $table = 'historial_eoq';

    public $timestamps = false; // 🔥 IMPORTANTE

    protected $fillable = [
        'demanda',
        'costo_pedido',
        'costo_mantenimiento',
        'resultado_eoq'
    ];
}