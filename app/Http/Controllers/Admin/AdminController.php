<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Cliente;
use App\Models\AtmCajero; // 👈 NUEVO
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTAR CLIENTES
    |--------------------------------------------------------------------------
    */
    public function clientes()
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $clientes = Cliente::all();

        return view('admin.clientes.index', compact('clientes'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM CREAR CLIENTE
    |--------------------------------------------------------------------------
    */
    public function crearClienteForm()
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        return view('admin.clientes.crear');
    }

    /*
    |--------------------------------------------------------------------------
    | CREAR CLIENTE
    |--------------------------------------------------------------------------
    */
    public function crearCliente(Request $request)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $request->validate([
            'cuenta' => 'required|unique:clientes',
            'nombre' => 'required',
            'banco' => 'required',
            'saldo' => 'required|numeric',
            'pin' => 'required',
            'email' => 'nullable|email',
            'password' => 'required|min:4',
            'estado' => 'required'
        ]);

        Cliente::create([
            'cuenta' => $request->cuenta,
            'nombre' => $request->nombre,
            'banco' => $request->banco,
            'saldo' => $request->saldo,
            'pin' => $request->pin,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'estado' => $request->estado
        ]);

        return redirect('/admin/clientes')
            ->with('success', 'Cliente creado correctamente');
    }

    /*
    |--------------------------------------------------------------------------
    | EDITAR CLIENTE FORM
    |--------------------------------------------------------------------------
    */
    public function editarClienteForm($cuenta)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $cliente = Cliente::findOrFail($cuenta);

        return view('admin.clientes.editar', compact('cliente'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDITAR CLIENTE
    |--------------------------------------------------------------------------
    */
    public function editarCliente(Request $request, $cuenta)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $cliente = Cliente::findOrFail($cuenta);

        $request->validate([
            'nombre' => 'required',
            'banco' => 'required',
            'saldo' => 'required|numeric',
            'pin' => 'required',
            'email' => 'nullable|email',
            'estado' => 'required'
        ]);

        $cliente->update([
            'nombre' => $request->nombre,
            'banco' => $request->banco,
            'saldo' => $request->saldo,
            'pin' => $request->pin,
            'email' => $request->email,
            'estado' => $request->estado
        ]);

        return redirect('/admin/clientes')
            ->with('success', 'Cliente actualizado correctamente');
    }

    /*
    |--------------------------------------------------------------------------
    | BLOQUEAR CLIENTE
    |--------------------------------------------------------------------------
    */
    public function bloquearCliente($cuenta)
    {
        $cliente = Cliente::findOrFail($cuenta);
        $cliente->bloqueado = true;
        $cliente->save();

        return back()->with('success', 'Cliente bloqueado');
    }

    /*
    |--------------------------------------------------------------------------
    | DESBLOQUEAR CLIENTE
    |--------------------------------------------------------------------------
    */
    public function desbloquearCliente($cuenta)
    {
        $cliente = Cliente::findOrFail($cuenta);
        $cliente->bloqueado = false;
        $cliente->save();

        return back()->with('success', 'Cliente desbloqueado');
    }

    /*
    |--------------------------------------------------------------------------
    | DAR BAJA CLIENTE
    |--------------------------------------------------------------------------
    */
    public function darBajaCliente($cuenta)
    {
        $cliente = Cliente::findOrFail($cuenta);
        $cliente->estado = 'BAJA';
        $cliente->save();

        return back()->with('success', 'Cliente dado de baja');
    }

    // ==========================================================
    // 🏧 CRUD ATM (NUEVO - SIN ROMPER NADA)
    // ==========================================================

    /*
    |--------------------------------------------------------------------------
    | LISTAR ATM
    |--------------------------------------------------------------------------
    */
    public function atmIndex()
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $atms = AtmCajero::all();

        return view('admin.atm.index', compact('atms'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM CREAR ATM
    |--------------------------------------------------------------------------
    */
    public function atmCrearForm()
    {
        return view('admin.atm.crear');
    }

    /*
    |--------------------------------------------------------------------------
    | CREAR ATM
    |--------------------------------------------------------------------------
    */
    public function atmCrear(Request $request)
    {
        $request->validate([
            'codigo' => 'required|unique:atm_cajeros',
            'nombre' => 'required',
            'efectivo_actual' => 'required|numeric'
        ]);

        AtmCajero::create([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'efectivo_actual' => $request->efectivo_actual,
            'estado' => 'ACTIVO'
        ]);

        return redirect('/admin/atm')
            ->with('success', 'ATM creado correctamente');
    }

    /*
    |--------------------------------------------------------------------------
    | EDITAR ATM FORM
    |--------------------------------------------------------------------------
    */
    public function atmEditarForm($id)
    {
        $atm = AtmCajero::findOrFail($id);

        return view('admin.atm.editar', compact('atm'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDITAR ATM
    |--------------------------------------------------------------------------
    */
    public function atmEditar(Request $request, $id)
    {
        $atm = AtmCajero::findOrFail($id);

        $atm->update([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'efectivo_actual' => $request->efectivo_actual
        ]);

        return redirect('/admin/atm')
            ->with('success', 'ATM actualizado');
    }

    /*
    |--------------------------------------------------------------------------
    | RECARGAR ATM
    |--------------------------------------------------------------------------
    */
    public function atmRecargar(Request $request, $id)
    {
        $atm = AtmCajero::findOrFail($id);

        $atm->efectivo_actual += $request->monto;
        $atm->estado = 'ACTIVO';
        $atm->save();

        return back()->with('success', 'ATM recargado correctamente');
    }

    /*
    |--------------------------------------------------------------------------
    | MANTENIMIENTO ATM
    |--------------------------------------------------------------------------
    */
    public function atmMantenimiento($id)
    {
        $atm = AtmCajero::findOrFail($id);

        $atm->estado = 'MANTENIMIENTO';
        $atm->save();

        return back()->with('success', 'ATM en mantenimiento');
    }

    /*
    |--------------------------------------------------------------------------
    | CAMBIAR ESTADO ATM
    |--------------------------------------------------------------------------
    */
    public function atmEstado($id, $estado)
    {
        $atm = AtmCajero::findOrFail($id);

        $atm->estado = $estado;
        $atm->save();

        return back()->with('success', 'Estado actualizado');
    }
}