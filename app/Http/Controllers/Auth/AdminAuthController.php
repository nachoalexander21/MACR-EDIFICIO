<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;

class AdminAuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function showLogin()
    {
        return view('auth.admin.login');
    }

    /**
     * Procesar login
     */
    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required',
            'pin' => 'required'
        ]);

        $admin = Admin::where('usuario', $request->usuario)
            ->where('pin', $request->pin)
            ->first();

        if (!$admin) {
            return back()
                ->withInput()
                ->with('error', 'Credenciales inválidas');
        }

        session([
            'admin' => $admin->id,
            'admin_nombre' => $admin->nombre,
            'admin_cargo' => $admin->cargo
        ]);

        return redirect('/admin/dashboard');
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin',
            'admin_nombre',
            'admin_cargo'
        ]);

        return redirect('/admin/login');
    }
}
