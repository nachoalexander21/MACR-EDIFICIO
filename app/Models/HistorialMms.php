<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialMms extends Model
{
    protected $table = 'historial_mms';

    public $timestamps = false; // 🔥 IMPORTANTE

    protected $fillable = [
        'lambda_val',
        'mu_val',
        'servidores',
        'resultado'
    ];
}