<?php

namespace App\Livewire\Admin\Partidos;

use App\Mail\NuevoPartido;
use App\Mail\PartidoActualizado;
use App\Mail\ResultadoPartido;
use App\Models\Equipo;
use App\Models\JugadorTemporada;
use App\Models\Partido;
use App\Models\Torneo;
use App\Models\Tutor;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $filtroTorneo    = '';
    public string $buscarRival     = '';
    public string $filtroResultado = '';

    public string $sortBy  = 'fecha';
    public string $sortDir = 'desc';

    public string $vista   = 'tabla';
    public string $calMes  = '';
    public bool   $mostrarForm    = false;
    public ?int   $editandoId     = null;

    public string $torneo_id  = '';
    public string $fecha      = '';
    public string $hora       = '';
    public string $rival      = '';
    public string $lugar      = '';
    public string $resultado  = 'pendiente';


    const RESULTADOS = ['pendiente', 'ganado', 'perdido', 'empate', 'cancelado'];

    protected array $rules = [
        'torneo_id' => 'required|exists:torneos,id',
        'fecha'     => 'required|date',
        'hora'      => 'nullable|date_format:H:i',
        'rival'     => 'required|min:2|max:150',
        'lugar'     => 'nullable|max:200',
        'resultado' => 'required|in:pendiente,ganado,perdido,empate,cancelado',
    ];

    protected array $messages = [
        'torneo_id.required' => 'Selecciona un torneo.',
        'fecha.required'     => 'La fecha es obligatoria.',
        'rival.required'     => 'El rival es obligatorio.',
        'hora.date_format'   => 'El formato de hora debe ser HH:MM.',
    ];

    public function mount(): void
    {
        $this->calMes = now()->format('Y-m');
    }

    public function updatingFiltroTorneo(): void   { $this->resetPage(); }
    public function updatingBuscarRival(): void     { $this->resetPage(); }
    public function updatedFiltroResultado(): void  { $this->resetPage(); }

    public function calAnterior(): void
    {
        $this->calMes = Carbon::createFromFormat('Y-m', $this->calMes)->subMonth()->format('Y-m');
    }

    public function calSiguiente(): void
    {
        $this->calMes = Carbon::createFromFormat('Y-m', $this->calMes)->addMonth()->format('Y-m');
    }

    public function sort(string $column): void
    {
        if (!in_array($column, ['fecha', 'torneo', 'rival', 'lugar', 'resultado'])) {
            return;
        }
        $this->sortDir = ($this->sortBy === $column && $this->sortDir === 'asc') ? 'desc' : 'asc';
        $this->sortBy  = $column;
        $this->resetPage();
    }

    public function abrirCrear(): void
    {
        $this->reset(['torneo_id', 'fecha', 'hora', 'rival', 'lugar', 'editandoId']);
        $this->resultado   = 'pendiente';
        $this->mostrarForm = true;
    }

    public function editar(int $id): void
    {
        $partido = Partido::findOrFail($id);
        $this->editandoId  = $partido->id;
        $this->torneo_id   = (string) $partido->torneo_id;
        $this->fecha       = $partido->fecha->format('Y-m-d');
        $this->hora        = $partido->hora ? substr($partido->hora, 0, 5) : '';
        $this->rival       = $partido->rival;
        $this->lugar       = $partido->lugar ?? '';
        $this->resultado   = $partido->resultado;
        $this->mostrarForm = true;
    }

    public function guardar(): void
    {
        $this->validate();

        $datos = [
            'torneo_id' => $this->torneo_id,
            'fecha'     => $this->fecha,
            'hora'      => $this->hora ?: null,
            'rival'     => $this->rival,
            'lugar'     => $this->lugar ?: null,
            'resultado' => $this->resultado,
        ];

        if ($this->editandoId) {
            $partido       = Partido::with('torneo')->findOrFail($this->editandoId);
            $resultadoViejo = $partido->resultado;

            // Detectar cambios de detalles solo si el partido estaba pendiente
            $cambios = [];
            if ($resultadoViejo === 'pendiente') {
                $cambios = $this->detectarCambios($partido, $datos);
            }

            $partido->update($datos);
            $partido->refresh();

            // Notificar cambios de horario/sede
            if (!empty($cambios)) {
                $enviados = $this->notificarTutores($partido, $cambios);
                $msg = $enviados > 0
                    ? "Notificación enviada a {$enviados} tutor(es)."
                    : "Partido actualizado (sin tutores con email para notificar).";
                $this->dispatch('toast', type: 'exito', message: $msg);
            }

            // Notificar resultado si cambió a ganado/perdido/empate
            $resultadosFinales = ['ganado', 'perdido', 'empate'];
            if ($resultadoViejo !== $partido->resultado && in_array($partido->resultado, $resultadosFinales)) {
                $this->notificarResultado($partido);
            }
        } else {
            $partido = Partido::with('torneo.categoria')->create($datos);
            $enviados = $this->notificarNuevoPartido($partido);
            $msg = $enviados > 0
                ? "Partido creado. Notificación enviada a {$enviados} tutor(es)."
                : "Partido creado (sin tutores con email para notificar).";
            $this->dispatch('toast', type: 'exito', message: $msg);
        }

        $this->cancelar();
    }

    private function detectarCambios(Partido $partido, array $nuevos): array
    {
        $cambios = [];

        $oldFecha = $partido->fecha->format('Y-m-d');
        if ($oldFecha !== $nuevos['fecha']) {
            $cambios[] = [
                'campo'   => 'Fecha',
                'antes'   => $partido->fecha->format('d/m/Y'),
                'despues' => \Carbon\Carbon::parse($nuevos['fecha'])->format('d/m/Y'),
            ];
        }

        $oldHora = $partido->hora;
        $newHora = $nuevos['hora'];
        if ($oldHora !== $newHora) {
            $cambios[] = [
                'campo'   => 'Hora',
                'antes'   => $oldHora ? substr($oldHora, 0, 5) : 'No definida',
                'despues' => $newHora ? substr($newHora, 0, 5) : 'No definida',
            ];
        }

        if ($partido->rival !== $nuevos['rival']) {
            $cambios[] = [
                'campo'   => 'Rival',
                'antes'   => $partido->rival,
                'despues' => $nuevos['rival'],
            ];
        }

        $oldLugar = $partido->lugar;
        $newLugar = $nuevos['lugar'];
        if ($oldLugar !== $newLugar) {
            $cambios[] = [
                'campo'   => 'Lugar',
                'antes'   => $oldLugar ?? 'No definido',
                'despues' => $newLugar ?? 'No definido',
            ];
        }

        return $cambios;
    }

    private function tutoresDelPartido(Partido $partido): \Illuminate\Support\Collection
    {
        $torneo = $partido->torneo;
        if (!$torneo) {
            return collect();
        }

        $jugadorIds = JugadorTemporada::where('temporada_id', $torneo->temporada_id)
            ->where('activo', true)
            ->when($torneo->categoria_id, fn ($q) => $q->where('categoria_id', $torneo->categoria_id))
            ->pluck('jugador_id');

        if ($jugadorIds->isEmpty()) {
            return collect();
        }

        return Tutor::whereHas('jugadores', fn ($q) => $q->whereIn('id', $jugadorIds))
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get();
    }

    private function notificarNuevoPartido(Partido $partido): int
    {
        $tutores = $this->tutoresDelPartido($partido);
        if ($tutores->isEmpty()) {
            return 0;
        }

        $equipo        = Equipo::actual();
        $nombreEquipo  = $equipo->nombre ?? 'ERP Americano';
        $colorPrimario = $equipo->color_primario ?? '#1a3a5c';
        $enviados      = 0;

        foreach ($tutores as $tutor) {
            try {
                Mail::to($tutor->email)->send(new NuevoPartido($partido, $nombreEquipo, $colorPrimario));
                $enviados++;
            } catch (\Throwable $e) {
                \Log::error('NuevoPartido error', ['email' => $tutor->email, 'error' => $e->getMessage()]);
            }
        }

        return $enviados;
    }

    private function notificarTutores(Partido $partido, array $cambios): int
    {
        $tutores = $this->tutoresDelPartido($partido);
        if ($tutores->isEmpty()) {
            return 0;
        }

        $equipo        = Equipo::actual();
        $nombreEquipo  = $equipo->nombre ?? 'ERP Americano';
        $colorPrimario = $equipo->color_primario ?? '#1a3a5c';
        $enviados      = 0;

        foreach ($tutores as $tutor) {
            try {
                Mail::to($tutor->email)->send(new PartidoActualizado($partido, $nombreEquipo, $cambios, $colorPrimario));
                $enviados++;
            } catch (\Throwable $e) {
                \Log::error('PartidoActualizado error', ['email' => $tutor->email, 'error' => $e->getMessage()]);
            }
        }

        return $enviados;
    }

    private function notificarResultado(Partido $partido): void
    {
        $tutores = $this->tutoresDelPartido($partido);
        if ($tutores->isEmpty()) {
            return;
        }

        $equipo        = Equipo::actual();
        $nombreEquipo  = $equipo->nombre ?? 'ERP Americano';
        $colorPrimario = $equipo->color_primario ?? '#1a3a5c';

        foreach ($tutores as $tutor) {
            try {
                Mail::to($tutor->email)->send(new ResultadoPartido($partido, $nombreEquipo, $colorPrimario));
            } catch (\Throwable $e) {
                \Log::error('ResultadoPartido error', ['email' => $tutor->email, 'error' => $e->getMessage()]);
            }
        }
    }

    public function actualizarResultado(int $id, string $resultado): void
    {
        if (!in_array($resultado, self::RESULTADOS)) {
            return;
        }

        $partido        = Partido::with('torneo')->findOrFail($id);
        $resultadoViejo = $partido->resultado;

        $partido->update(['resultado' => $resultado]);

        $resultadosFinales = ['ganado', 'perdido', 'empate'];
        if ($resultadoViejo !== $resultado && in_array($resultado, $resultadosFinales)) {
            $partido->resultado = $resultado;
            $this->notificarResultado($partido);
        }
    }

    public function eliminar(int $id): void
    {
        Partido::findOrFail($id)->delete();
    }

    public function cancelar(): void
    {
        $this->reset(['torneo_id', 'fecha', 'hora', 'rival', 'lugar', 'editandoId', 'mostrarForm', 'resultado']);
        $this->resultado = 'pendiente';
    }

    public function render()
    {
        $torneos = Torneo::orderByDesc('id')->get();
        $equipo  = Equipo::actual();

        if ($this->vista === 'calendario') {
            [$year, $month] = explode('-', $this->calMes);

            $partidosCal = Partido::with('torneo')
                ->when($this->filtroTorneo,    fn ($q) => $q->where('torneo_id', $this->filtroTorneo))
                ->when($this->buscarRival,     fn ($q) => $q->where('rival', 'like', "%{$this->buscarRival}%"))
                ->when($this->filtroResultado, fn ($q) => $q->where('resultado', $this->filtroResultado))
                ->whereYear('fecha', $year)
                ->whereMonth('fecha', $month)
                ->orderBy('fecha')->orderBy('hora')
                ->get()
                ->groupBy(fn ($p) => $p->fecha->format('Y-m-d'));

            return view('livewire.admin.partidos.index', [
                'partidos'    => collect(),
                'torneos'     => $torneos,
                'partidosCal' => $partidosCal,
            ])->layout('layouts.admin', compact('equipo'));
        }

        $dir      = $this->sortDir === 'asc' ? 'asc' : 'desc';
        $partidos = Partido::with('torneo')
            ->when($this->filtroTorneo,    fn ($q) => $q->where('torneo_id', $this->filtroTorneo))
            ->when($this->buscarRival,     fn ($q) => $q->where('rival', 'like', "%{$this->buscarRival}%"))
            ->when($this->filtroResultado, fn ($q) => $q->where('resultado', $this->filtroResultado))
            ->when($this->sortBy === 'torneo', fn ($q) =>
                $q->select('partidos.*')
                  ->leftJoin('torneos', 'partidos.torneo_id', '=', 'torneos.id')
                  ->orderBy('torneos.nombre', $dir)
            )
            ->when($this->sortBy !== 'torneo', fn ($q) =>
                $q->orderBy('partidos.' . $this->sortBy, $dir)
            )
            ->when($this->sortBy === 'fecha', fn ($q) => $q->orderByDesc('partidos.hora'))
            ->paginate(15);

        return view('livewire.admin.partidos.index', [
            'partidos'    => $partidos,
            'torneos'     => $torneos,
            'partidosCal' => collect(),
        ])->layout('layouts.admin', compact('equipo'));
    }
}
