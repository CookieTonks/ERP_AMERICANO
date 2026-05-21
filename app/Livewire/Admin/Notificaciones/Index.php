<?php

namespace App\Livewire\Admin\Notificaciones;

use App\Mail\RecordatorioPago;
use App\Models\Cargo;
use App\Models\Equipo;
use App\Models\Notificacion;
use App\Models\Tutor;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $tab             = 'enviar';   // 'enviar' | 'historial'
    public string $buscarHistorial = '';
    public string $filtroTipo      = '';         // '' | 'email' | 'whatsapp'

    public function switchTab(string $tab): void
    {
        $this->tab = $tab;
        $this->resetPage();
    }

    public function updatedBuscarHistorial(): void { $this->resetPage(); }
    public function updatedFiltroTipo(): void      { $this->resetPage(); }

    // ── Email ────────────────────────────────────────────────────────────────

    public function enviarEmail(int $tutorId): void
    {
        $resultado = $this->cargarTutorConSaldo($tutorId);
        if (!$resultado || $resultado['jugadores']->isEmpty()) {
            $this->dispatch('toast', type: 'error', message: 'No hay saldo pendiente para este tutor.');
            return;
        }

        $tutor      = $resultado['tutor'];
        $jugadores  = $resultado['jugadores'];
        $equipo     = Equipo::actual();

        if (!$tutor->email) {
            $this->dispatch('toast', type: 'error', message: 'El tutor no tiene correo registrado.');
            return;
        }

        Mail::to($tutor->email)
            ->send(new RecordatorioPago($tutor, $jugadores, $equipo->nombre ?? 'ERP Americano', $equipo->color_primario ?? '#1a3a5c'));

        Notificacion::create([
            'tutor_id' => $tutor->id,
            'tipo'     => 'email',
            'asunto'   => 'Recordatorio de pago pendiente',
            'resumen'  => $jugadores->map(fn ($j) => $j['nombre'] . ': $' . number_format($j['saldo'], 2))->join(' | '),
        ]);

        $this->dispatch('toast', type: 'exito', message: "Correo enviado a {$tutor->email}");
    }

    public function enviarEmailTodos(): void
    {
        $tutores   = $this->tutoresConSaldo();
        $enviados  = 0;
        $sinCorreo = 0;

        foreach ($tutores as $datos) {
            if (!$datos['tutor']->email) { $sinCorreo++; continue; }

            $eq = Equipo::actual();
            Mail::to($datos['tutor']->email)
                ->send(new RecordatorioPago(
                    $datos['tutor'],
                    $datos['jugadores'],
                    $eq->nombre ?? 'ERP Americano',
                    $eq->color_primario ?? '#1a3a5c'
                ));

            Notificacion::create([
                'tutor_id' => $datos['tutor']->id,
                'tipo'     => 'email',
                'asunto'   => 'Recordatorio masivo de pago',
                'resumen'  => $datos['jugadores']->map(fn ($j) => $j['nombre'] . ': $' . number_format($j['saldo'], 2))->join(' | '),
            ]);

            $enviados++;
        }

        $msg = "Se enviaron {$enviados} correos.";
        if ($sinCorreo) $msg .= " {$sinCorreo} tutor(es) sin correo registrado.";
        $this->dispatch('toast', type: 'exito', message: $msg);
    }

    // ── WhatsApp ─────────────────────────────────────────────────────────────

    public function abrirWhatsApp(int $tutorId): void
    {
        $resultado = $this->cargarTutorConSaldo($tutorId);
        if (!$resultado) return;

        $tutor   = $resultado['tutor'];
        $equipo  = Equipo::actual();
        $mensaje = $this->generarMensajeWa($tutor, $resultado['jugadores'], $equipo->nombre ?? 'ERP Americano');
        $numero  = $this->limpiarTelefono($tutor->telefono ?? '');
        $url     = 'https://wa.me/' . ($numero ? $numero : '') . '?text=' . rawurlencode($mensaje);

        Notificacion::create([
            'tutor_id' => $tutor->id,
            'tipo'     => 'whatsapp',
            'asunto'   => null,
            'resumen'  => $resultado['jugadores']->map(fn ($j) => $j['nombre'] . ': $' . number_format($j['saldo'], 2))->join(' | '),
        ]);

        $this->dispatch('abrir-url', url: $url);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function cargarTutorConSaldo(int $tutorId): ?array
    {
        $tutor = Tutor::with([
            'jugadores.cargos' => fn ($q) => $q->withSum('pagos', 'monto')->with('conceptoPago'),
        ])->findOrFail($tutorId);

        $jugadores = $tutor->jugadores->map(fn ($j) => [
            'nombre'           => $j->nombre,
            'saldo'            => $j->cargos->sum(fn ($c) => max(0, (float) $c->monto - (float) ($c->pagos_sum_monto ?? 0))),
            'cargos_pendientes'=> $j->cargos->filter(fn ($c) => max(0, (float) $c->monto - (float) ($c->pagos_sum_monto ?? 0)) > 0.009),
        ])->filter(fn ($j) => $j['saldo'] > 0.009)->values();

        return ['tutor' => $tutor, 'jugadores' => $jugadores];
    }

    private function tutoresConSaldo(): \Illuminate\Support\Collection
    {
        return Tutor::with([
            'jugadores.cargos' => fn ($q) => $q->withSum('pagos', 'monto')->with('conceptoPago'),
        ])->get()->map(fn ($tutor) => [
            'tutor'    => $tutor,
            'jugadores'=> $tutor->jugadores->map(fn ($j) => [
                'nombre'            => $j->nombre,
                'saldo'             => $j->cargos->sum(fn ($c) => max(0, (float) $c->monto - (float) ($c->pagos_sum_monto ?? 0))),
                'cargos_pendientes' => $j->cargos->filter(fn ($c) => max(0, (float) $c->monto - (float) ($c->pagos_sum_monto ?? 0)) > 0.009),
            ])->filter(fn ($j) => $j['saldo'] > 0.009)->values(),
        ])->filter(fn ($d) => $d['jugadores']->sum('saldo') > 0.009)->values();
    }

    private function generarMensajeWa(Tutor $tutor, \Illuminate\Support\Collection $jugadores, string $equipo): string
    {
        $msg = "Hola {$tutor->nombre}, le contactamos de *{$equipo}* para recordarle los siguientes pagos pendientes:\n\n";

        foreach ($jugadores as $j) {
            $msg .= "🏈 *{$j['nombre']}*\n";
            foreach ($j['cargos_pendientes'] as $c) {
                $saldo = max(0, (float) $c->monto - (float) ($c->pagos_sum_monto ?? 0));
                $msg  .= "  • {$c->conceptoPago->nombre}: $" . number_format($saldo, 2);
                if ($c->fecha_vencimiento) {
                    $msg .= ' (vence ' . $c->fecha_vencimiento->format('d/m/Y') . ')';
                }
                $msg .= "\n";
            }
            $msg .= "  *Total: $" . number_format($j['saldo'], 2) . "*\n\n";
        }

        $msg .= 'Gracias por su atención.';
        return $msg;
    }

    private function limpiarTelefono(string $telefono): string
    {
        $digits = preg_replace('/\D/', '', $telefono);
        if (!$digits) return '';
        // Si no empieza con código de país, asumir México (+52)
        if (strlen($digits) === 10) {
            $digits = '52' . $digits;
        }
        return $digits;
    }

    // ── Render ───────────────────────────────────────────────────────────────

    public function render()
    {
        $tutoresData = $this->tutoresConSaldo();

        $historial = Notificacion::with('tutor')
            ->when($this->buscarHistorial, fn ($q) =>
                $q->whereHas('tutor', fn ($t) =>
                    $t->where('nombre', 'like', '%' . $this->buscarHistorial . '%')
                )
            )
            ->when($this->filtroTipo, fn ($q) => $q->where('tipo', $this->filtroTipo))
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('livewire.admin.notificaciones.index', [
            'tutoresData' => $tutoresData,
            'historial'   => $historial,
        ])->layout('layouts.admin', ['equipo' => Equipo::actual()]);
    }
}
