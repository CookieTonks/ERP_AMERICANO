<?php

namespace App\Livewire\Admin\Catalogos;

use App\Models\Categoria;
use Livewire\Component;

class Categorias extends Component
{
    public string $nombre = '';
    public string $buscar = '';
    public ?int $editandoId = null;
    public bool $mostrarForm = false;

    protected array $rules = [
        'nombre' => 'required|min:2|max:100',
    ];

    protected array $messages = [
        'nombre.required' => 'El nombre es obligatorio.',
        'nombre.min'      => 'Mínimo 2 caracteres.',
    ];

    public function abrirCrear(): void
    {
        $this->reset(['nombre', 'editandoId']);
        $this->mostrarForm = true;
    }

    public function editar(int $id): void
    {
        $categoria = Categoria::findOrFail($id);
        $this->editandoId  = $categoria->id;
        $this->nombre      = $categoria->nombre;
        $this->mostrarForm = true;
    }

    public function guardar(): void
    {
        $this->validate();

        if ($this->editandoId) {
            Categoria::findOrFail($this->editandoId)->update(['nombre' => $this->nombre]);
        } else {
            Categoria::create(['nombre' => $this->nombre]);
        }

        $this->reset(['nombre', 'editandoId', 'mostrarForm']);
        $this->dispatch('guardado');
    }

    public function toggleActiva(int $id): void
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->update(['activa' => !$categoria->activa]);
    }

    public function cancelar(): void
    {
        $this->reset(['nombre', 'editandoId', 'mostrarForm']);
    }

    public function render()
    {
        return view('livewire.admin.catalogos.categorias', [
            'categorias' => Categoria::orderBy('nombre')
                ->when($this->buscar, fn ($q) => $q->where('nombre', 'like', "%{$this->buscar}%"))
                ->get(),
        ])->layout('layouts.admin', ['equipo' => \App\Models\Equipo::actual()]);
    }
}
