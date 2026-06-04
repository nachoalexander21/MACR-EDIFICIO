<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $primaryKey = 'cuenta';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'cuenta',
        'nombre',
        'banco',
        'saldo',
        'pin',
        'password',
        'email',
        'estado',
        'bloqueado'
    ];
}