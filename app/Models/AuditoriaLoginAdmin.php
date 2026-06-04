<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditoriaLoginAdmin extends Model
{
    protected $table = 'auditoria_login_admin';

    public $timestamps = false;

    protected $fillable = [
        'usuario',
        'resultado',
        'ip'
    ];
}