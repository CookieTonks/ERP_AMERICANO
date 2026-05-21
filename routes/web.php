<?php

use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Catalogos\Categorias;
use App\Livewire\Admin\Catalogos\ConceptosPago;
use App\Livewire\Admin\Catalogos\Temporadas;
use App\Livewire\Admin\Configuracion\Equipo;
use App\Livewire\Admin\Tutores\Index as Tutores;
use App\Livewire\Admin\Jugadores\Index as Jugadores;
use App\Livewire\Admin\Torneos\Index as Torneos;
use App\Livewire\Admin\Partidos\Index as Partidos;
use App\Livewire\Admin\Cargos\Index as Cargos;
use App\Livewire\Admin\Pagos\Index as Pagos;
use App\Livewire\Admin\Reportes\Index as Reportes;
use App\Livewire\Admin\Notificaciones\Index as Notificaciones;
use App\Livewire\Jugador\Dashboard as JugadorDashboard;
use App\Livewire\Jugador\EstadoCuenta;
use App\Livewire\Jugador\Partidos as JugadorPartidos;
use App\Livewire\Jugador\Perfil as JugadorPerfil;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Raíz → redirige según rol
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return Auth::user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('jugador.dashboard');
});

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->middleware('auth')->name('logout');

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/categorias', Categorias::class)->name('categorias');
    Route::get('/temporadas', Temporadas::class)->name('temporadas');
    Route::get('/conceptos-pago', ConceptosPago::class)->name('conceptos-pago');
    Route::get('/tutores', Tutores::class)->name('tutores');
    Route::get('/jugadores', Jugadores::class)->name('jugadores');
    Route::get('/torneos', Torneos::class)->name('torneos');
    Route::get('/partidos', Partidos::class)->name('partidos');
    Route::get('/cargos', Cargos::class)->name('cargos');
    Route::get('/pagos', Pagos::class)->name('pagos');
    Route::get('/reportes', Reportes::class)->name('reportes');
    Route::get('/notificaciones', Notificaciones::class)->name('notificaciones');
});

Route::middleware(['auth', 'developer'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/equipo', Equipo::class)->name('equipo');
});

// Preview de correos (solo admin, solo en local)
Route::middleware(['auth', 'admin'])->prefix('admin/preview')->name('admin.preview.')->group(function () {
    Route::get('/partido-manana', function () {
        $partido = \App\Models\Partido::with('torneo')->where('resultado', 'pendiente')->latest('fecha')->first();
        if (!$partido) {
            return '<p style="font-family:sans-serif;padding:2rem">No hay partidos pendientes para previsualizar.</p>';
        }
        $equipo = \App\Models\Equipo::actual();
        return new \App\Mail\RecordatorioPartido(
            $partido,
            $equipo->nombre ?? 'ERP Americano',
            $equipo->color_primario ?? '#1a3a5c'
        );
    })->name('partido-manana');

    Route::get('/resultado-partido/{resultado?}', function (string $resultado = 'ganado') {
        $partido = \App\Models\Partido::with('torneo')->latest()->first();
        if (!$partido) {
            return '<p style="font-family:sans-serif;padding:2rem">No hay partidos para previsualizar.</p>';
        }
        if (!in_array($resultado, ['ganado', 'perdido', 'empate'])) {
            $resultado = 'ganado';
        }
        $partido->resultado = $resultado;
        $equipo = \App\Models\Equipo::actual();
        return new \App\Mail\ResultadoPartido($partido, $equipo->nombre ?? 'ERP Americano', $equipo->color_primario ?? '#1a3a5c');
    })->name('resultado-partido');

    Route::get('/recordatorio-pago-proximo', function () {
        $equipo = \App\Models\Equipo::actual();
        $nombreEquipo = $equipo->nombre ?? 'ERP Americano';
        $colorPrimario = $equipo->color_primario ?? '#1a3a5c';

        // Toma cualquier cargo con fecha_vencimiento futura y saldo pendiente para previsualizar
        $cargos = \App\Models\Cargo::with(['jugador.tutor', 'conceptoPago'])
            ->withSum('pagos', 'monto')
            ->whereNotNull('fecha_vencimiento')
            ->whereHas('jugador.tutor')
            ->orderBy('fecha_vencimiento')
            ->get()
            ->filter(fn($c) => $c->saldoPendiente() > 0)
            ->take(3);

        if ($cargos->isEmpty()) {
            return '<p style="font-family:sans-serif;padding:2rem">No hay cargos con fecha de vencimiento para previsualizar.</p>';
        }

        $tutor = $cargos->first()->jugador->tutor;
        return new \App\Mail\RecordatorioPagoProximo($tutor, $cargos->values(), $nombreEquipo, $colorPrimario);
    })->name('recordatorio-pago-proximo');

    Route::get('/voucher-pago', function () {
        $pago = \App\Models\Pago::with(['cargo.jugador.tutor', 'cargo.conceptoPago', 'recibidoPor'])->latest()->first();
        if (!$pago) {
            return '<p style="font-family:sans-serif;padding:2rem">No hay pagos registrados para previsualizar.</p>';
        }
        $equipo = \App\Models\Equipo::actual();
        $saldoNuevo = max(0, (float) $pago->cargo->monto - (float) ($pago->cargo->pagos()->sum('monto')));
        return new \App\Mail\VoucherPago(
            $pago,
            $saldoNuevo,
            $equipo->nombre ?? 'ERP Americano',
            $equipo->color_primario ?? '#1a3a5c'
        );
    })->name('voucher-pago');

    Route::get('/nuevo-partido', function () {
        $partido = \App\Models\Partido::with('torneo.categoria')->where('resultado', 'pendiente')->latest('fecha')->first();
        if (!$partido) {
            return 'No hay partidos pendientes para previsualizar.';
        }
        $equipo = \App\Models\Equipo::actual();
        return new \App\Mail\NuevoPartido(
            $partido,
            $equipo->nombre ?? 'ERP Americano',
            $equipo->color_primario ?? '#1a3a5c'
        );
    })->name('nuevo-partido');
});

// Jugador / Tutor
Route::middleware(['auth', 'jugador_tutor'])->prefix('mi-cuenta')->name('jugador.')->group(function () {
    Route::get('/dashboard', JugadorDashboard::class)->name('dashboard');
    Route::get('/estado-cuenta', EstadoCuenta::class)->name('estado-cuenta');
    Route::get('/partidos', JugadorPartidos::class)->name('partidos');
    Route::get('/perfil', JugadorPerfil::class)->name('perfil');
});
