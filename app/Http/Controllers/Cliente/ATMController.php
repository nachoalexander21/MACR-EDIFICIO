<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Cliente;
use App\Models\Movimiento;
use App\Models\AtmCajero;
use App\Models\Transferencia;
use App\Models\NotificacionCliente;

use Barryvdh\DomPDF\Facade\Pdf;

class ATMController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SALDO
    |--------------------------------------------------------------------------
    */
    public function saldo()
    {
        if (!session()->has('cliente')) {
            return redirect('/cliente/login');
        }

        $cliente = Cliente::find(session('cliente'));

        return view('cliente.saldo', compact('cliente'));
    }

    /*
    |--------------------------------------------------------------------------
    | HISTORIAL MOVIMIENTOS
    |--------------------------------------------------------------------------
    */
    public function historial()
    {
        if (!session()->has('cliente')) {
            return redirect('/cliente/login');
        }

        $movimientos = Movimiento::where('cuenta', session('cliente'))
            ->orderBy('id', 'desc')
            ->get();

        return view('cliente.historial', compact('movimientos'));
    }

    /*
    |--------------------------------------------------------------------------
    | 📥 DEPÓSITO (MODIFICADO CON ATM)
    |--------------------------------------------------------------------------
    */
    public function procesarDeposito(Request $request)
    {
        if (!session()->has('cliente')) {
            return redirect('/cliente/login');
        }

        $request->validate([
            'monto' => 'required|numeric|min:1'
        ]);

        $cliente = Cliente::find(session('cliente'));

        // 🔥 ATM ACTIVO
        $atm = AtmCajero::find(session('atm_id'));

        if ($atm) {
            $atm->efectivo_actual += $request->monto;
            $atm->save();
        }

        // 💰 SALDO CLIENTE (YA EXISTÍA)
        $cliente->saldo += $request->monto;
        $cliente->save();

        Movimiento::create([
            'cuenta' => $cliente->cuenta,
            'atm_id' => session('atm_id'), // 🔥 AHORA SÍ SE GUARDA
            'tipo' => 'DEPOSITO',
            'monto' => $request->monto
        ]);

        NotificacionCliente::create([
            'cuenta' => $cliente->cuenta,
            'titulo' => 'Depósito realizado',
            'mensaje' => 'Se acreditó Bs ' . $request->monto . ' a tu cuenta'
        ]);

        return redirect('/cliente/dashboard')
            ->with('success', 'Depósito realizado correctamente');
    }

    /*
    |--------------------------------------------------------------------------
    | 📤 RETIRO (MODIFICADO CON ATM)
    |--------------------------------------------------------------------------
    */
    public function procesarRetiro(Request $request)
    {
        if (!session()->has('cliente')) {
            return redirect('/cliente/login');
        }

        $request->validate([
            'monto' => 'required|numeric|min:1'
        ]);

        $cliente = Cliente::find(session('cliente'));

        if ($cliente->saldo < $request->monto) {
            return redirect('/cliente/dashboard')
                ->with('error', 'Saldo insuficiente');
        }

        // 🔥 ATM
        $atm = AtmCajero::find(session('atm_id'));

        if ($atm) {
            if ($atm->efectivo_actual < $request->monto) {
                return redirect('/cliente/dashboard')
                    ->with('error', 'ATM sin efectivo suficiente');
            }

            $atm->efectivo_actual -= $request->monto;
            $atm->save();
        }

        // 💰 CLIENTE
        $cliente->saldo -= $request->monto;
        $cliente->save();

        Movimiento::create([
            'cuenta' => $cliente->cuenta,
            'atm_id' => session('atm_id'), // 🔥 NUEVO
            'tipo' => 'RETIRO',
            'monto' => $request->monto
        ]);

        NotificacionCliente::create([
            'cuenta' => $cliente->cuenta,
            'titulo' => 'Retiro realizado',
            'mensaje' => 'Se retiró Bs ' . $request->monto . ' de tu cuenta'
        ]);

        return redirect('/cliente/dashboard')
            ->with('success', 'Retiro realizado correctamente');
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSFERENCIA FORM
    |--------------------------------------------------------------------------
    */
    public function transferenciaForm()
    {
        if (!session()->has('cliente')) {
            return redirect('/cliente/login');
        }

        $cliente = Cliente::find(session('cliente'));

        return view('cliente.transferencia', compact('cliente'));
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSFERENCIA
    |--------------------------------------------------------------------------
    */
    public function procesarTransferencia(Request $request)
    {
        if (!session()->has('cliente')) {
            return redirect('/cliente/login');
        }

        $request->validate([
            'cuenta_destino' => 'required',
            'monto' => 'required|numeric|min:1'
        ]);

        $origen = Cliente::find(session('cliente'));
        $destino = Cliente::where('cuenta', $request->cuenta_destino)->first();

        if (!$destino) {
            return back()->with('error', 'Cuenta destino no existe');
        }

        if ($origen->saldo < $request->monto) {
            return back()->with('error', 'Saldo insuficiente');
        }

        $origen->saldo -= $request->monto;
        $destino->saldo += $request->monto;

        $origen->save();
        $destino->save();

        Transferencia::create([
            'cuenta_origen' => $origen->cuenta,
            'cuenta_destino' => $destino->cuenta,
            'monto' => $request->monto
        ]);

        return redirect('/cliente/dashboard')
            ->with('success', 'Transferencia realizada correctamente');
    }

    /*
    |--------------------------------------------------------------------------
    | HISTORIAL COMPLETO
    |--------------------------------------------------------------------------
    */
    public function historialCompleto()
    {
        if (!session()->has('cliente')) {
            return redirect('/cliente/login');
        }

        $cuenta = session('cliente');

        $movimientos = Movimiento::where('cuenta', $cuenta)->get();

        $transferencias = Transferencia::where('cuenta_origen', $cuenta)
            ->orWhere('cuenta_destino', $cuenta)
            ->get()
            ->map(function ($t) use ($cuenta) {
                return (object)[
                    'id' => $t->id,
                    'tipo' => ($t->cuenta_origen == $cuenta)
                        ? 'TRANSFERENCIA ENVIADA'
                        : 'TRANSFERENCIA RECIBIDA',
                    'monto' => $t->monto,
                    'fecha' => $t->created_at
                ];
            });

        $historial = $movimientos->concat($transferencias)
            ->sortByDesc('created_at');

        return view('cliente.historial_completo', compact('historial'));
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICACIONES
    |--------------------------------------------------------------------------
    */
    public function notificaciones()
    {
        if (!session()->has('cliente')) {
            return redirect('/cliente/login');
        }

        $notificaciones = NotificacionCliente::where('cuenta', session('cliente'))
            ->orderBy('id', 'desc')
            ->get();

        return view('cliente.notificaciones', compact('notificaciones'));
    }
}