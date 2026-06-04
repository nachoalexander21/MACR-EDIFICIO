<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtmCajero extends Model
{
    protected $table = 'atm_cajeros';

    protected $fillable = [
        'codigo',
        'nombre',
        'sucursal_id',
        'latitud',
        'longitud',
        'efectivo_actual',
        'capacidad_maxima',
        'estado'
    ];

    public $timestamps = false;
}

