<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Cliente;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session()->has('cliente')) {
            return redirect('/cliente/login');
        }

        $cliente = Cliente::find(session('cliente'));

        return view(
            'cliente.dashboard',
            compact('cliente')
        );
    }
}