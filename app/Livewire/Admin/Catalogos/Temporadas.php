<?php

namespace App\Livewire\Admin\Catalogos;

use App\Models\Configuracion;
use App\Models\Temporada;
use Livewire\Component;

class Temporadas extends Component
{
    public string $nombre = '';
    public string $anio   = '';
    public string $buscar = '';
    public ?int   $editandoId = null;
    public bool   $mostrarForm = false;

    protected array $rules = [
        'nombre' => 'required|min:2|max:100',
        'anio'   => 'required|integer|min:2000|max:2100',
    ];

    protected array $messages = [
        'nombre.required' => 'El nombre es obligatorio.',
        'anio.required'   => 'El año es obligatorio.',
        'anio.integer'    => 'Ingresa un año válido.',
    ];

    public function abrirCrear(): void
    {
        $this->reset(['nombre', 'anio', 'editandoId']);
        $this->anio = (string) date('Y');
        $this->mostrarForm = true;
    }

    public function editar(int $id): void
    {
        $temporada = Temporada::findOrFail($id);
        $this->editandoId  = $temporada->id;
        $this->nombre      = $temporada->nombre;
        $this->anio        = (string) $temporada->anio;
        $this->mostrarForm = true;
    }

    public function guardar(): void
    {
        $this->validate();

        if ($this->editandoId) {
            Temporada::findOrFail($this->editandoId)->update([
                'nombre' => $this->nombre,
                'anio'   => $this->anio,
            ]);
        } else {
            Temporada::create(['nombre' => $this->nombre, 'anio' => $this->anio]);
        }

        $this->reset(['nombre', 'anio', 'editandoId', 'mostrarForm']);
    }

    public function activar(int $id): void
    {
        Configuracion::set('temporada_activa_id', $id);
    }

    public function cancelar(): void
    {
        $this->reset(['nombre', 'anio', 'editandoId', 'mostrarForm']);
    }

    public function render()
    {
        return view('livewire.admin.catalogos.temporadas', [
            'temporadas'        => Temporada::orderByDesc('anio')
                ->when($this->buscar, fn ($q) => $q->where('nombre', 'like', "%{$this->buscar}%"))
                ->get(),
            'temporadaActivaId' => (int) Configuracion::get('temporada_activa_id'),
        ])->layout('layouts.admin', ['equipo' => \App\Models\Equipo::actual()]);
    }
}
