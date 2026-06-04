<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificacionCliente extends Model
{
    protected $table = 'notificaciones_cliente';

    protected $fillable = [
        'cuenta',
        'titulo',
        'mensaje',
        'leida'
    ];
}