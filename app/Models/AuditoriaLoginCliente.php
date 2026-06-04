<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditoriaLoginCliente extends Model
{
    protected $table = 'auditoria_login_clientes';

    public $timestamps = false;

    protected $fillable = [
        'cuenta',
        'resultado',
        'ip'
    ];
}