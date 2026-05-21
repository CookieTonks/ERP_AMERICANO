<?php

namespace App\Livewire\Admin\Torneos;

use App\Models\Categoria;
use App\Models\Equipo;
use App\Models\Temporada;
use App\Models\Torneo;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $buscar           = '';
    public string $filtroCategoria  = '';
    public string $filtroTemporada  = '';
    public bool   $mostrarForm      = false;
    public ?int   $editandoId       = null;

    public string $nombre       = '';
    public string $temporada_id = '';
    public string $categoria_id = '';

    protected array $rules = [
        'nombre'       => 'required|min:2|max:150',
        'temporada_id' => 'required|exists:temporadas,id',
        'categoria_id' => 'required|exists:categorias,id',
    ];

    protected array $messages = [
        'nombre.required'       => 'El nombre es obligatorio.',
        'temporada_id.required' => 'Selecciona una temporada.',
        'categoria_id.required' => 'Selecciona una categoría.',
    ];

    public function updatingBuscar(): void          { $this->resetPage(); }
    public function updatedFiltroCategoria(): void  { $this->resetPage(); }
    public function updatedFiltroTemporada(): void  { $this->resetPage(); }

    public function abrirCrear(): void
    {
        $this->reset(['nombre', 'temporada_id', 'categoria_id', 'editandoId']);
        $this->mostrarForm = true;
    }

    public function editar(int $id): void
    {
        $torneo = Torneo::findOrFail($id);
        $this->editandoId   = $torneo->id;
        $this->nombre       = $torneo->nombre;
        $this->temporada_id = (string) $torneo->temporada_id;
        $this->categoria_id = (string) $torneo->categoria_id;
        $this->mostrarForm  = true;
    }

    public function guardar(): void
    {
        $this->validate();

        $datos = [
            'nombre'       => $this->nombre,
            'temporada_id' => $this->temporada_id,
            'categoria_id' => $this->categoria_id,
        ];

        if ($this->editandoId) {
            Torneo::findOrFail($this->editandoId)->update($datos);
        } else {
            Torneo::create($datos);
        }

        $this->cancelar();
    }

    public function cancelar(): void
    {
        $this->reset(['nombre', 'temporada_id', 'categoria_id', 'editandoId', 'mostrarForm']);
    }

    public function eliminar(int $id): void
    {
        $torneo = Torneo::withCount('partidos')->findOrFail($id);

        if ($torneo->partidos_count > 0) {
            $this->dispatch('toast', type: 'error', message: 'No puedes eliminar un torneo con partidos registrados.');
            return;
        }

        $torneo->delete();
    }

    public function render()
    {
        $torneos = Torneo::with(['temporada', 'categoria'])->withCount('partidos')
            ->when($this->buscar,          fn ($q) => $q->where('nombre', 'like', "%{$this->buscar}%"))
            ->when($this->filtroCategoria, fn ($q) => $q->where('categoria_id', $this->filtroCategoria))
            ->when($this->filtroTemporada, fn ($q) => $q->where('temporada_id', $this->filtroTemporada))
            ->orderByDesc('id')
            ->paginate(15);

        $temporadas = Temporada::orderByDesc('id')->get();
        $categorias = Categoria::orderBy('nombre')->get();

        return view('livewire.admin.torneos.index', compact('torneos', 'temporadas', 'categorias'))
            ->layout('layouts.admin', ['equipo' => Equipo::actual()]);
    }
}
