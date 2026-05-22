<?php

namespace App\Livewire\Admin\Cargos;

use App\Mail\VoucherPago;
use App\Models\Cargo;
use App\Models\CargoGrupo;
use App\Models\Categoria;
use App\Models\ConceptoPago;
use App\Models\Equipo;
use App\Models\JugadorTemporada;
use App\Models\Jugador;
use App\Models\Pago;
use App\Models\Temporada;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // Filtros
    public string $buscarJugador  = '';
    public string $filtroConcepto = '';
    public string $filtroEstatus  = '';

    // Ordenamiento
    public string $sortBy  = 'created_at';
    public string $sortDir = 'desc';

    // Modal crear/editar cargo
    public string $tipoForm    = '';
    public bool   $mostrarForm = false;
    public ?int   $editandoId  = null;

    public string $concepto_pago_id  = '';
    public string $monto             = '';
    public string $fecha_vencimiento = '';
    public string $jugador_id        = '';
    public string $descripcion       = '';
    public string $nombre_grupo      = '';
    public string $temporada_id      = '';
    public string $categoria_id      = '';

    // Modal abono
    public bool   $mostrarAbonar    = false;
    public ?int   $abonandoCargoId  = null;
    public string $cargoJugador     = '';
    public string $cargoConcepto    = '';
    public float  $cargoMontoTotal  = 0;
    public float  $cargoYaPagado    = 0;
    public string $ab_monto         = '';
    public string $ab_fecha         = '';
    public string $ab_metodo        = '';
    public string $ab_referencia    = '';
    public string $ab_notas         = '';

    public function updatingBuscarJugador(): void  { $this->resetPage(); }
    public function updatingFiltroConcepto(): void { $this->resetPage(); }
    public function updatingFiltroEstatus(): void  { $this->resetPage(); }

    public function sort(string $column): void
    {
        if (!in_array($column, ['jugador', 'concepto', 'monto', 'saldo', 'fecha_vencimiento', 'estatus', 'created_at'])) {
            return;
        }
        $this->sortDir = ($this->sortBy === $column && $this->sortDir === 'asc') ? 'desc' : 'asc';
        $this->sortBy  = $column;
        $this->resetPage();
    }

    public function updatedConceptoPagoId(): void
    {
        if ($this->concepto_pago_id) {
            $concepto = ConceptoPago::find($this->concepto_pago_id);
            if ($concepto?->monto_sugerido > 0) {
                $this->monto = number_format((float) $concepto->monto_sugerido, 2, '.', '');
            }
        }
    }

    // ── Crear / Editar cargo ────────────────────────────────────────────────

    public function abrirIndividual(): void
    {
        $this->reset(['jugador_id', 'concepto_pago_id', 'monto', 'fecha_vencimiento', 'descripcion', 'editandoId']);
        $this->tipoForm    = 'individual';
        $this->mostrarForm = true;
    }

    public function abrirGrupal(): void
    {
        $this->reset(['nombre_grupo', 'concepto_pago_id', 'monto', 'fecha_vencimiento', 'temporada_id', 'categoria_id']);
        $this->tipoForm    = 'grupal';
        $this->mostrarForm = true;
    }

    public function editar(int $id): void
    {
        $cargo = Cargo::findOrFail($id);
        $this->editandoId        = $cargo->id;
        $this->jugador_id        = (string) $cargo->jugador_id;
        $this->concepto_pago_id  = (string) $cargo->concepto_pago_id;
        $this->monto             = number_format((float) $cargo->monto, 2, '.', '');
        $this->fecha_vencimiento = $cargo->fecha_vencimiento?->format('Y-m-d') ?? '';
        $this->descripcion       = $cargo->descripcion ?? '';
        $this->tipoForm          = 'individual';
        $this->mostrarForm       = true;
    }

    public function guardarIndividual(): void
    {
        $datos = $this->validate([
            'jugador_id'        => 'required|exists:jugadores,id',
            'concepto_pago_id'  => 'required|exists:conceptos_pago,id',
            'monto'             => 'required|numeric|min:0.01',
            'fecha_vencimiento' => 'nullable|date',
            'descripcion'       => 'nullable|max:255',
        ], [
            'jugador_id.required'       => 'Selecciona un jugador.',
            'concepto_pago_id.required' => 'Selecciona un concepto.',
            'monto.required'            => 'El monto es obligatorio.',
            'monto.min'                 => 'El monto debe ser mayor a cero.',
        ]);

        $datos['fecha_vencimiento'] = $this->fecha_vencimiento ?: null;
        $datos['descripcion']       = $this->descripcion ?: null;

        if ($this->editandoId) {
            Cargo::findOrFail($this->editandoId)->update($datos);
        } else {
            Cargo::create($datos);
        }

        $this->cancelar();
    }

    public function guardarGrupal(): void
    {
        $this->validate([
            'nombre_grupo'      => 'required|min:2|max:200',
            'concepto_pago_id'  => 'required|exists:conceptos_pago,id',
            'temporada_id'      => 'required|exists:temporadas,id',
            'categoria_id'      => 'nullable|exists:categorias,id',
            'monto'             => 'required|numeric|min:0.01',
            'fecha_vencimiento' => 'nullable|date',
        ], [
            'nombre_grupo.required'     => 'Escribe un nombre para el grupo.',
            'concepto_pago_id.required' => 'Selecciona un concepto.',
            'temporada_id.required'     => 'Selecciona una temporada.',
            'monto.required'            => 'El monto es obligatorio.',
            'monto.min'                 => 'El monto debe ser mayor a cero.',
        ]);

        $cargoGrupo = CargoGrupo::create([
            'nombre'            => $this->nombre_grupo,
            'concepto_pago_id'  => $this->concepto_pago_id,
            'temporada_id'      => $this->temporada_id,
            'categoria_id'      => $this->categoria_id ?: null,
            'monto'             => $this->monto,
            'fecha_vencimiento' => $this->fecha_vencimiento ?: null,
        ]);

        $query = JugadorTemporada::where('temporada_id', $this->temporada_id)->where('activo', true);
        if ($this->categoria_id) {
            $query->where('categoria_id', $this->categoria_id);
        }

        $ahora   = now();
        $inserts = $query->get()->map(fn ($jt) => [
            'jugador_id'        => $jt->jugador_id,
            'cargo_grupo_id'    => $cargoGrupo->id,
            'concepto_pago_id'  => (int) $this->concepto_pago_id,
            'monto'             => (float) $this->monto,
            'fecha_vencimiento' => $this->fecha_vencimiento ?: null,
            'descripcion'       => null,
            'created_at'        => $ahora,
            'updated_at'        => $ahora,
        ])->toArray();

        if (empty($inserts)) {
            $cargoGrupo->delete();
            $this->addError('categoria_id', 'No hay jugadores activos en la temporada/categoría seleccionada.');
            return;
        }

        Cargo::insert($inserts);
        $this->dispatch('toast', type: 'exito', message: count($inserts) . ' cargos generados correctamente.');
        $this->cancelar();
    }

    public function eliminar(int $id): void
    {
        $cargo = Cargo::withCount('pagos')->findOrFail($id);
        if ($cargo->pagos_count > 0) {
            $this->dispatch('toast', type: 'error', message: 'No se puede eliminar un cargo con pagos registrados. Elimina los pagos primero.');
            return;
        }
        $cargo->delete();
    }

    public function cancelar(): void
    {
        $this->reset([
            'tipoForm', 'mostrarForm', 'editandoId',
            'jugador_id', 'concepto_pago_id', 'monto', 'fecha_vencimiento',
            'descripcion', 'nombre_grupo', 'temporada_id', 'categoria_id',
        ]);
    }

    // ── Abonar ──────────────────────────────────────────────────────────────

    public function abrirAbonar(int $id): void
    {
        $cargo = Cargo::with(['jugador', 'conceptoPago'])->withSum('pagos', 'monto')->findOrFail($id);

        $this->abonandoCargoId = $cargo->id;
        $this->cargoJugador    = $cargo->jugador->nombre ?? '';
        $this->cargoConcepto   = $cargo->conceptoPago->nombre ?? '';
        $this->cargoMontoTotal = (float) $cargo->monto;
        $this->cargoYaPagado   = (float) ($cargo->pagos_sum_monto ?? 0);
        $this->ab_fecha        = now()->format('Y-m-d');
        $this->ab_monto        = number_format($cargo->saldoPendiente(), 2, '.', '');
        $this->ab_metodo       = '';
        $this->ab_referencia   = '';
        $this->ab_notas        = '';
        $this->mostrarAbonar   = true;
    }

    public function guardarAbono(): void
    {
        $saldo = $this->cargoMontoTotal - $this->cargoYaPagado;

        $this->validate([
            'ab_monto'      => ['required', 'numeric', 'min:0.01', 'max:' . $saldo],
            'ab_fecha'      => 'required|date',
            'ab_metodo'     => 'nullable|in:efectivo,transferencia,tarjeta,otro',
            'ab_referencia' => 'nullable|max:100',
            'ab_notas'      => 'nullable|max:255',
        ], [
            'ab_monto.required' => 'El monto es obligatorio.',
            'ab_monto.min'      => 'El monto debe ser mayor a cero.',
            'ab_monto.max'      => 'El monto no puede superar el saldo pendiente ($' . number_format($saldo, 2) . ').',
            'ab_fecha.required' => 'La fecha es obligatoria.',
        ]);

        $pago = Pago::create([
            'cargo_id'        => $this->abonandoCargoId,
            'monto'           => $this->ab_monto,
            'fecha'           => $this->ab_fecha,
            'metodo'          => $this->ab_metodo ?: null,
            'referencia'      => $this->ab_referencia ?: null,
            'notas'           => $this->ab_notas ?: null,
            'recibido_por_id' => auth()->id(),
        ]);

        $this->enviarVoucher($pago);

        $this->dispatch('toast', type: 'exito', message: 'Pago registrado correctamente.');
        $this->cancelarAbono();
    }

    private function enviarVoucher(Pago $pago): void
    {
        $pago->load(['cargo.jugador.tutor', 'cargo.conceptoPago', 'recibidoPor']);

        $tutor = $pago->cargo->jugador->tutor ?? null;
        if (!$tutor?->email) {
            return;
        }

        $saldoNuevo = max(0, $this->cargoMontoTotal - $this->cargoYaPagado - (float) $pago->monto);

        $equipo = Equipo::actual();

        try {
            Mail::to($tutor->email)->send(new VoucherPago(
                $pago,
                $saldoNuevo,
                $equipo->nombre ?? 'ERP Americano',
                $equipo->color_primario ?? '#1a3a5c',
            ));
        } catch (\Throwable) {
            // No interrumpe el flujo si el correo falla
        }
    }

    public function cancelarAbono(): void
    {
        $this->reset([
            'mostrarAbonar', 'abonandoCargoId',
            'cargoJugador', 'cargoConcepto', 'cargoMontoTotal', 'cargoYaPagado',
            'ab_monto', 'ab_fecha', 'ab_metodo', 'ab_referencia', 'ab_notas',
        ]);
    }

    public function render()
    {
        $sum     = '(SELECT COALESCE(SUM(monto),0) FROM pagos WHERE pagos.cargo_id = cargos.id)';
        $dir     = $this->sortDir === 'asc' ? 'asc' : 'desc';
        $joinSort = in_array($this->sortBy, ['jugador', 'concepto']);

        $cargos = Cargo::with(['jugador', 'conceptoPago', 'cargoGrupo'])
            ->when(!$joinSort, fn ($q) => $q->withSum('pagos', 'monto'))
            ->when($joinSort,  fn ($q) => $q->selectRaw("cargos.*, {$sum} as pagos_sum_monto"))
            ->when($this->buscarJugador, fn ($q) =>
                $q->whereHas('jugador', fn ($j) => $j->where('nombre', 'like', "%{$this->buscarJugador}%"))
            )
            ->when($this->filtroConcepto, fn ($q) => $q->where('concepto_pago_id', $this->filtroConcepto))
            ->when($this->filtroEstatus === 'pendiente', fn ($q) => $q->whereDoesntHave('pagos'))
            ->when($this->filtroEstatus === 'parcial', fn ($q) =>
                $q->whereHas('pagos')->whereRaw("{$sum} < cargos.monto")
            )
            ->when($this->filtroEstatus === 'pagado', fn ($q) =>
                $q->whereRaw("{$sum} >= cargos.monto")->whereHas('pagos')
            )
            ->when($this->sortBy === 'jugador', fn ($q) =>
                $q->leftJoin('jugadores', 'cargos.jugador_id', '=', 'jugadores.id')
                  ->orderBy('jugadores.nombre', $dir)
            )
            ->when($this->sortBy === 'concepto', fn ($q) =>
                $q->leftJoin('conceptos_pago', 'cargos.concepto_pago_id', '=', 'conceptos_pago.id')
                  ->orderBy('conceptos_pago.nombre', $dir)
            )
            ->when($this->sortBy === 'saldo', fn ($q) =>
                $q->orderByRaw("(cargos.monto - {$sum}) {$dir}")
            )
            ->when($this->sortBy === 'estatus', fn ($q) =>
                $q->orderByRaw("{$sum} / NULLIF(cargos.monto, 0) {$dir}")
            )
            ->when(!in_array($this->sortBy, ['jugador', 'concepto', 'saldo', 'estatus']), fn ($q) =>
                $q->orderBy('cargos.' . $this->sortBy, $dir)
            )
            ->paginate(15);

        $jugadores  = Jugador::orderBy('nombre')->get();
        $conceptos  = ConceptoPago::where('activo', true)->orderBy('nombre')->get();
        $temporadas = Temporada::orderByDesc('id')->get();
        $categorias = Categoria::where('activa', true)->orderBy('nombre')->get();

        return view('livewire.admin.cargos.index',
            compact('cargos', 'jugadores', 'conceptos', 'temporadas', 'categorias'))
            ->layout('layouts.admin', ['equipo' => Equipo::actual()]);
    }
}
