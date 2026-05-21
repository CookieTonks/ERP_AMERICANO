<?php

namespace App\Livewire\Admin\Jugadores;

use App\Models\Categoria;
use App\Models\Configuracion;
use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\JugadorTemporada;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    // Filtros
    public string $buscar      = '';
    public string $filtroCategoria = '';

    // Modal
    public bool   $mostrarForm = false;
    public ?int   $editandoId  = null;

    // Campos jugador
    public string $nombre           = '';
    public string $fecha_nacimiento = '';
    public int    $tutor_id         = 0;
    public        $foto             = null;
    public ?string $fotoActual      = null;

    // Asignación temporada
    public int    $categoria_id     = 0;

    // Acceso (opcional)
    public bool   $crearAcceso      = false;
    public string $acceso_email     = '';
    public string $acceso_password  = '';

    // Modal inscripción
    public bool   $mostrarInscripcion  = false;
    public ?int   $inscribiendoId      = null;
    public string $inscribiendoNombre  = '';
    public string $ins_temporada_id    = '';
    public string $ins_categoria_id    = '';

    protected function rules(): array
    {
        $emailRule = $this->crearAcceso
            ? 'required|email|unique:users,email' . ($this->editandoId ? ",{$this->jugadorAccesoUserId()}" : '')
            : 'nullable';

        return [
            'nombre'          => 'required|min:2|max:150',
            'fecha_nacimiento'=> 'nullable|date|before:today',
            'tutor_id'        => 'required|exists:tutores,id',
            'categoria_id'    => 'required|exists:categorias,id',
            'foto'            => 'nullable|image|max:2048',
            'acceso_email'    => $emailRule,
            'acceso_password' => $this->crearAcceso && !$this->editandoId ? 'required|min:6' : 'nullable|min:6',
        ];
    }

    protected array $messages = [
        'nombre.required'     => 'El nombre es obligatorio.',
        'tutor_id.required'   => 'Selecciona un tutor.',
        'categoria_id.required' => 'Selecciona una categoría.',
        'acceso_email.required' => 'El correo es obligatorio para crear acceso.',
        'acceso_email.unique'   => 'Ese correo ya está en uso.',
        'acceso_password.required' => 'La contraseña es obligatoria.',
        'acceso_password.min'   => 'Mínimo 6 caracteres.',
    ];

    public function updatingBuscar(): void      { $this->resetPage(); }
    public function updatingFiltroCategoria(): void { $this->resetPage(); }

    public function abrirCrear(): void
    {
        $this->resetForm();
        $this->mostrarForm = true;
    }

    public function editar(int $id): void
    {
        $jugador = Jugador::with(['temporadaActual.categoria', 'user'])->findOrFail($id);
        $this->editandoId       = $jugador->id;
        $this->nombre           = $jugador->nombre;
        $this->fecha_nacimiento = $jugador->fecha_nacimiento?->format('Y-m-d') ?? '';
        $this->tutor_id         = $jugador->tutor_id;
        $this->fotoActual       = $jugador->foto;
        $this->categoria_id     = $jugador->temporadaActual?->categoria_id ?? 0;
        $this->crearAcceso      = $jugador->user_id !== null;
        $this->acceso_email     = $jugador->user?->email ?? '';
        $this->mostrarForm      = true;
    }

    public function guardar(): void
    {
        $this->validate();

        $temporadaId = (int) Configuracion::get('temporada_activa_id');

        // Foto
        $fotoPath = $this->fotoActual;
        if ($this->foto) {
            if ($fotoPath) Storage::disk('public')->delete($fotoPath);
            $fotoPath = $this->foto->store('jugadores', 'public');
        }

        // User de acceso
        $userId = null;
        if ($this->crearAcceso && $this->acceso_email) {
            if ($this->editandoId) {
                $jugador = Jugador::findOrFail($this->editandoId);
                $user = $jugador->user ?? new User();
                $user->fill(['nombre' => $this->nombre, 'email' => $this->acceso_email, 'role' => 'jugador']);
                if ($this->acceso_password) $user->password = Hash::make($this->acceso_password);
                $user->save();
                $userId = $user->id;
            } else {
                $user = User::create([
                    'nombre'   => $this->nombre,
                    'email'    => $this->acceso_email,
                    'password' => Hash::make($this->acceso_password),
                    'role'     => 'jugador',
                ]);
                $userId = $user->id;
            }
        }

        $datos = [
            'nombre'           => $this->nombre,
            'fecha_nacimiento' => $this->fecha_nacimiento ?: null,
            'tutor_id'         => $this->tutor_id,
            'foto'             => $fotoPath,
            'user_id'          => $userId,
        ];

        if ($this->editandoId) {
            $jugador = Jugador::findOrFail($this->editandoId);
            $jugador->update($datos);

            JugadorTemporada::updateOrCreate(
                ['jugador_id' => $jugador->id, 'temporada_id' => $temporadaId],
                ['categoria_id' => $this->categoria_id, 'activo' => true]
            );
        } else {
            $jugador = Jugador::create($datos);

            JugadorTemporada::create([
                'jugador_id'  => $jugador->id,
                'temporada_id'=> $temporadaId,
                'categoria_id'=> $this->categoria_id,
                'activo'      => true,
            ]);

            $this->jugadorNuevoId = $jugador->id;
            // Phase 4: aquí se verificará cargo_grupos y se mostrará la alerta
        }

        $this->cancelar();
    }

    public function abrirInscripcion(int $id): void
    {
        $jugador = Jugador::with('temporadaActual')->findOrFail($id);
        $this->inscribiendoId     = $jugador->id;
        $this->inscribiendoNombre = $jugador->nombre;
        $this->ins_temporada_id   = (string) (Configuracion::get('temporada_activa_id') ?? '');
        $this->ins_categoria_id   = (string) ($jugador->temporadaActual?->categoria_id ?? '');
        $this->mostrarInscripcion = true;
    }

    public function guardarInscripcion(): void
    {
        $this->validate([
            'ins_temporada_id' => 'required|exists:temporadas,id',
            'ins_categoria_id' => 'required|exists:categorias,id',
        ], [
            'ins_temporada_id.required' => 'Selecciona una temporada.',
            'ins_categoria_id.required' => 'Selecciona una categoría.',
        ]);

        JugadorTemporada::updateOrCreate(
            ['jugador_id' => $this->inscribiendoId, 'temporada_id' => $this->ins_temporada_id],
            ['categoria_id' => $this->ins_categoria_id, 'activo' => true]
        );

        $this->reset(['mostrarInscripcion', 'inscribiendoId', 'inscribiendoNombre',
                      'ins_temporada_id', 'ins_categoria_id']);
    }

    public function cancelarInscripcion(): void
    {
        $this->reset(['mostrarInscripcion', 'inscribiendoId', 'inscribiendoNombre',
                      'ins_temporada_id', 'ins_categoria_id']);
    }

    public function cancelar(): void
    {
        $this->resetForm();
        $this->mostrarForm = false;
    }

    private function resetForm(): void
    {
        $this->reset([
            'editandoId', 'nombre', 'fecha_nacimiento', 'tutor_id',
            'foto', 'fotoActual', 'categoria_id',
            'crearAcceso', 'acceso_email', 'acceso_password',
        ]);
    }

    private function jugadorAccesoUserId(): ?int
    {
        return $this->editandoId
            ? Jugador::find($this->editandoId)?->user_id
            : null;
    }

    public function render()
    {
        $temporadaId = (int) Configuracion::get('temporada_activa_id');

        $jugadores = Jugador::with(['tutor', 'temporadaActual.categoria'])
            ->when($this->buscar, fn ($q) => $q->where('nombre', 'like', "%{$this->buscar}%"))
            ->when($this->filtroCategoria, fn ($q) => $q->whereHas(
                'temporadaActual',
                fn ($q2) => $q2->where('categoria_id', $this->filtroCategoria)
            ))
            ->orderBy('nombre')
            ->paginate(15);

        return view('livewire.admin.jugadores.index', [
            'jugadores'  => $jugadores,
            'tutores'    => Tutor::orderBy('nombre')->get(),
            'categorias' => Categoria::where('activa', true)->orderBy('nombre')->get(),
            'temporadas' => \App\Models\Temporada::orderByDesc('anio')->get(),
        ])->layout('layouts.admin', ['equipo' => Equipo::actual()]);
    }
}
