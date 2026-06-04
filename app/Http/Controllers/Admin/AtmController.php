<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AtmCajero;

class AtmController extends Controller
{
    /*
    |------------------------------------------
    | LISTAR ATM
    |------------------------------------------
    */
    public function index()
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $atms = AtmCajero::all();

        return view('admin.atm.index', compact('atms'));
    }

    /*
    |------------------------------------------
    | FORM CREAR
    |------------------------------------------
    */
    public function crearForm()
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        return view('admin.atm.crear');
    }

    /*
    |------------------------------------------
    | CREAR ATM
    |------------------------------------------
    */
    public function crear(Request $request)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $request->validate([
            'codigo' => 'required|unique:atm_cajeros,codigo',
            'nombre' => 'required',
            'efectivo_actual' => 'required|numeric',
            'latitud' => 'required',
            'longitud' => 'required'
        ]);

        AtmCajero::create([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'efectivo_actual' => $request->efectivo_actual,
            'capacidad_maxima' => 100000,
            'estado' => 'ACTIVO',
            'latitud' => $request->latitud,
            'longitud' => $request->longitud,
        ]);

        return redirect('/admin/atm')
            ->with('success', 'ATM creado correctamente');
    }

    /*
    |------------------------------------------
    | EDITAR ATM
    |------------------------------------------
    */
    public function editarForm($id)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $atm = AtmCajero::findOrFail($id);

        return view('admin.atm.editar', compact('atm'));
    }

    /*
    |------------------------------------------
    | EDITAR ATM (CORREGIDO ✔)
    |------------------------------------------
    */
    public function editar(Request $request, $id)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $atm = AtmCajero::findOrFail($id);

        $request->validate([
            'codigo' => 'required',
            'nombre' => 'required',
            'efectivo_actual' => 'required|numeric',
            'capacidad_maxima' => 'nullable|numeric',
            'latitud' => 'nullable',
            'longitud' => 'nullable'
        ]);

        $atm->update([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,

            // 🔥 CORRECCIÓN IMPORTANTE
            'efectivo_actual' => $request->efectivo_actual,

            'capacidad_maxima' => $request->capacidad_maxima ?? $atm->capacidad_maxima,
            'latitud' => $request->latitud ?? $atm->latitud,
            'longitud' => $request->longitud ?? $atm->longitud,
        ]);

        return redirect('/admin/atm')
            ->with('success', 'ATM actualizado correctamente');
    }

    /*
    |------------------------------------------
    | RECARGAR ATM
    |------------------------------------------
    */
    public function recargar(Request $request, $id)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $atm = AtmCajero::findOrFail($id);

        $request->validate([
            'monto' => 'required|numeric|min:1'
        ]);

        $atm->efectivo_actual += $request->monto;
        $atm->estado = 'ACTIVO';
        $atm->save();

        return back()->with('success', 'ATM recargado correctamente');
    }

    /*
    |------------------------------------------
    | MANTENIMIENTO
    |------------------------------------------
    */
    public function mantenimiento($id)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $atm = AtmCajero::findOrFail($id);

        $atm->estado = 'MANTENIMIENTO';
        $atm->save();

        return back()->with('success', 'ATM en mantenimiento');
    }

    /*
    |------------------------------------------
    | CAMBIAR ESTADO
    |------------------------------------------
    */
    public function estado($id, $estado)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $atm = AtmCajero::findOrFail($id);

        $atm->estado = $estado;
        $atm->save();

        return back()->with('success', 'Estado actualizado');
    }

    /*
    |------------------------------------------
    | 🗺️ MAPA ATM
    |------------------------------------------
    */
    public function mapa()
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $atms = AtmCajero::all();

        return view('admin.atm.mapa', compact('atms'));
    }
}   