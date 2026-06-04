<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\ClienteAuthController;
use App\Http\Controllers\Auth\AdminAuthController;

use App\Http\Controllers\Cliente\DashboardController;
use App\Http\Controllers\Cliente\ATMController as ClienteATMController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AtmController;

/*
|--------------------------------------------------------------------------
| MODELS
|--------------------------------------------------------------------------
*/

use App\Models\Cliente;
use App\Models\Movimiento;
use App\Models\AtmCajero;
use App\Models\HistorialEoq;
use App\Models\HistorialMms;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return 'SIS BANCO INTELIGENTE ATM FUNCIONANDO';
});

/*
|--------------------------------------------------------------------------
| CLIENTE AUTH
|--------------------------------------------------------------------------
*/

Route::get('/cliente/login', [ClienteAuthController::class, 'showLogin']);
Route::post('/cliente/login', [ClienteAuthController::class, 'login']);
Route::get('/cliente/logout', [ClienteAuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| CLIENTE DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/cliente/dashboard', [DashboardController::class, 'index']);

/*
|--------------------------------------------------------------------------
| CLIENTE OPERACIONES
|--------------------------------------------------------------------------
*/

Route::get('/cliente/saldo', [ClienteATMController::class, 'saldo']);
Route::get('/cliente/historial', [ClienteATMController::class, 'historial']);
Route::get('/cliente/historial-completo', [ClienteATMController::class, 'historialCompleto']);

Route::get('/cliente/deposito', [ClienteATMController::class, 'depositoForm']);
Route::post('/cliente/deposito', [ClienteATMController::class, 'procesarDeposito']);

Route::get('/cliente/retiro', [ClienteATMController::class, 'retiroForm']);
Route::post('/cliente/retiro', [ClienteATMController::class, 'procesarRetiro']);

Route::get('/cliente/transferencia', [ClienteATMController::class, 'transferenciaForm']);
Route::post('/cliente/transferencia', [ClienteATMController::class, 'procesarTransferencia']);

Route::get('/cliente/transferencias', [ClienteATMController::class, 'historialTransferencias']);

Route::get('/cliente/pdf-transferencia/{id}', [ClienteATMController::class, 'comprobanteTransferencia']);

Route::get('/cliente/notificaciones', [ClienteATMController::class, 'notificaciones']);

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::get('/admin/logout', [AdminAuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', function () {

    if (!session()->has('admin')) {
        return redirect('/admin/login');
    }

    $clientes = Cliente::count();
    $atmActivos = AtmCajero::where('estado', 'ACTIVO')->count();
    $atmSinEfectivo = AtmCajero::where('efectivo_actual', '<=', 0)->count();
    $dineroBanco = Cliente::sum('saldo');

    $movimientos = Movimiento::orderBy('id', 'desc')->limit(10)->get();

    return view('admin.dashboard', compact(
        'clientes',
        'atmActivos',
        'atmSinEfectivo',
        'dineroBanco',
        'movimientos'
    ));
});

/*
|--------------------------------------------------------------------------
| CRUD CLIENTES ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/clientes', [AdminController::class, 'clientes']);
Route::get('/admin/clientes/crear', [AdminController::class, 'crearClienteForm']);
Route::post('/admin/clientes/crear', [AdminController::class, 'crearCliente']);
Route::get('/admin/clientes/editar/{cuenta}', [AdminController::class, 'editarClienteForm']);
Route::post('/admin/clientes/editar/{cuenta}', [AdminController::class, 'editarCliente']);
Route::get('/admin/clientes/bloquear/{cuenta}', [AdminController::class, 'bloquearCliente']);
Route::get('/admin/clientes/desbloquear/{cuenta}', [AdminController::class, 'desbloquearCliente']);
Route::get('/admin/clientes/baja/{cuenta}', [AdminController::class, 'darBajaCliente']);

/*
|--------------------------------------------------------------------------
| CRUD ATM ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/atm', [AtmController::class, 'index']);
Route::get('/admin/atm/crear', [AtmController::class, 'crearForm']);
Route::post('/admin/atm/crear', [AtmController::class, 'crear']);
Route::get('/admin/atm/editar/{id}', [AtmController::class, 'editarForm']);
Route::post('/admin/atm/editar/{id}', [AtmController::class, 'editar']);
Route::post('/admin/atm/recargar/{id}', [AtmController::class, 'recargar']);
Route::get('/admin/atm/mantenimiento/{id}', [AtmController::class, 'mantenimiento']);
Route::get('/admin/atm/estado/{id}/{estado}', [AtmController::class, 'estado']);
Route::get('/admin/atm/mapa', [AtmController::class, 'mapa']);

/*
|--------------------------------------------------------------------------
| 📊 INVESTIGACIÓN OPERATIVA (IO)
|--------------------------------------------------------------------------
*/

Route::get('/admin/io', function () {
    if (!session()->has('admin')) {
        return redirect('/admin/login');
    }
    return view('admin.io.eoq');
});

/*
|--------------------------------------------------------------------------
| EOQ
|--------------------------------------------------------------------------
*/

Route::get('/admin/io/eoq', function () {
    if (!session()->has('admin')) {
        return redirect('/admin/login');
    }
    return view('admin.io.eoq');
});

Route::post('/admin/io/eoq/calcular', function (\Illuminate\Http\Request $request) {

    if (!session()->has('admin')) {
        return redirect('/admin/login');
    }

    $request->validate([
        'demanda' => 'required|numeric',
        'costo_orden' => 'required|numeric',
        'costo_mantenimiento' => 'required|numeric',
    ]);

    $eoq = sqrt(
        (2 * $request->demanda * $request->costo_orden) /
        $request->costo_mantenimiento
    );

    HistorialEoq::create([
        'demanda' => $request->demanda,
        'costo_pedido' => $request->costo_orden,
        'costo_mantenimiento' => $request->costo_mantenimiento,
        'resultado_eoq' => $eoq
    ]);

    return view('admin.io.eoq_resultado', compact('eoq', 'request'));
});

/*
|--------------------------------------------------------------------------
| M/M/s
|--------------------------------------------------------------------------
*/

Route::get('/admin/io/mms', function () {
    if (!session()->has('admin')) {
        return redirect('/admin/login');
    }
    return view('admin.io.mms');
});

Route::post('/admin/io/mms/calcular', function (\Illuminate\Http\Request $request) {

    if (!session()->has('admin')) {
        return redirect('/admin/login');
    }

    $request->validate([
        'lambda' => 'required|numeric',
        'mu' => 'required|numeric',
        's' => 'required|numeric',
    ]);

    $rho = $request->lambda / ($request->s * $request->mu);

    HistorialMms::create([
        'lambda_val' => $request->lambda,
        'mu_val' => $request->mu,
        'servidores' => $request->s,
        'resultado' => json_encode(['rho' => $rho])
    ]);

    return view('admin.io.mms_resultado', compact('rho', 'request'));
});

/*
|--------------------------------------------------------------------------
| 📄 REPORTES ADMIN (MOVIMIENTOS)
|--------------------------------------------------------------------------
*/

Route::get('/admin/reportes', function () {

    if (!session()->has('admin')) {
        return redirect('/admin/login');
    }

    $movimientos = Movimiento::orderBy('id', 'desc')->get();

    return view('admin.reportes.index', compact('movimientos'));
});