<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IOController extends Controller
{
    public function index()
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        return view('admin.io.index');
    }

    /*
    |----------------------------------
    | EOQ
    |----------------------------------
    */
    public function eoqForm()
    {
        return view('admin.io.eoq');
    }

    public function calcularEOQ(Request $request)
    {
        $d = $request->demanda;
        $s = $request->costo_pedido;
        $h = $request->costo_mantenimiento;

        // EOQ fórmula
        $eoq = sqrt((2 * $d * $s) / $h);

        return view('admin.io.eoq', compact('eoq'));
    }

    /*
    |----------------------------------
    | M/M/s
    |----------------------------------
    */
    public function mmsForm()
    {
        return view('admin.io.mms');
    }

    public function calcularMMS(Request $request)
    {
        $lambda = $request->lambda;
        $mu = $request->mu;
        $s = $request->servidores;

        // Utilización
        $rho = $lambda / ($s * $mu);

        // resultado básico simplificado (nivel académico)
        $lq = ($rho * pow(($lambda / $mu), 2)) / (2 * (1 - $rho));

        return view('admin.io.mms', compact('rho', 'lq'));
    }
}