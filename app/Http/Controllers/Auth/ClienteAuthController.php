<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\AtmCajero;

class ClienteAuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function showLogin()
    {
        // 🔥 ATMs disponibles (solo activos y con dinero)
        $atms = AtmCajero::where('estado', 'ACTIVO')
            ->where('efectivo_actual', '>', 0)
            ->get();

        return view('auth.cliente.login', compact('atms'));
    }

    /**
     * Procesar login
     */
    public function login(Request $request)
    {
        $request->validate([
            'cuenta' => 'required',
            'pin' => 'required',
            'atm_id' => 'required' // 🔥 NUEVO CAMPO ATM
        ]);

        // 🔥 VALIDAR CLIENTE
        $cliente = Cliente::where('cuenta', $request->cuenta)
            ->where('pin', $request->pin)
            ->first();

        if (!$cliente) {
            return back()
                ->withInput()
                ->with('error', 'Cuenta o PIN incorrectos');
        }

        // 🔥 VALIDAR ATM
        $atm = AtmCajero::where('id', $request->atm_id)
            ->where('estado', 'ACTIVO')
            ->where('efectivo_actual', '>', 0)
            ->first();

        if (!$atm) {
            return back()
                ->with('error', 'ATM no disponible o sin efectivo');
        }

        // 🔥 SESIÓN COMPLETA (SIN ROMPER LO EXISTENTE)
        session([
            // 👇 sistema actual
            'cliente' => $cliente->cuenta,
            'cliente_nombre' => $cliente->nombre,
            'cliente_saldo' => $cliente->saldo,

            // 👇 NUEVO sistema ATM
            'atm_id' => $atm->id,
            'atm_codigo' => $atm->codigo,
        ]);

        return redirect('/cliente/dashboard');
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        $request->session()->forget([
            'cliente',
            'cliente_nombre',
            'cliente_saldo',

            // 🔥 NUEVO
            'atm_id',
            'atm_codigo'
        ]);

        return redirect('/cliente/login');
    }
}