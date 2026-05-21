<?php

namespace App\Livewire\Admin\Tutores;

use App\Models\Equipo;
use App\Models\Tutor;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string  $buscar      = '';
    public bool    $mostrarForm = false;
    public ?int    $editandoId  = null;

    // Campos del formulario
    public string $nombre      = '';
    public string $telefono    = '';
    public string $email       = '';
    public string $parentesco  = '';
    public string $notas       = '';

    protected array $rules = [
        'nombre'     => 'required|min:2|max:150',
        'telefono'   => 'nullable|max:20',
        'email'      => 'nullable|email|max:150',
        'parentesco' => 'nullable|max:50',
        'notas'      => 'nullable|max:1000',
    ];

    protected array $messages = [
        'nombre.required' => 'El nombre es obligatorio.',
        'email.email'     => 'Ingresa un correo válido.',
    ];

    public function updatingBuscar(): void
    {
        $this->resetPage();
    }

    public function abrirCrear(): void
    {
        $this->reset(['nombre', 'telefono', 'email', 'parentesco', 'notas', 'editandoId']);
        $this->mostrarForm = true;
    }

    public function editar(int $id): void
    {
        $tutor = Tutor::findOrFail($id);
        $this->editandoId  = $tutor->id;
        $this->nombre      = $tutor->nombre;
        $this->telefono    = $tutor->telefono ?? '';
        $this->email       = $tutor->email ?? '';
        $this->parentesco  = $tutor->parentesco ?? '';
        $this->notas       = $tutor->notas ?? '';
        $this->mostrarForm = true;
    }

    public function guardar(): void
    {
        $this->validate();

        $datos = [
            'nombre'     => $this->nombre,
            'telefono'   => $this->telefono ?: null,
            'email'      => $this->email ?: null,
            'parentesco' => $this->parentesco ?: null,
            'notas'      => $this->notas ?: null,
        ];

        if ($this->editandoId) {
            Tutor::findOrFail($this->editandoId)->update($datos);
        } else {
            Tutor::create($datos);
        }

        $this->cancelar();
    }

    public function cancelar(): void
    {
        $this->reset(['nombre', 'telefono', 'email', 'parentesco', 'notas', 'editandoId', 'mostrarForm']);
    }

    public function render()
    {
        $tutores = Tutor::withCount('jugadores')
            ->when($this->buscar, fn ($q) => $q->where('nombre', 'like', "%{$this->buscar}%"))
            ->orderBy('nombre')
            ->paginate(15);

        return view('livewire.admin.tutores.index', ['tutores' => $tutores])
            ->layout('layouts.admin', ['equipo' => Equipo::actual()]);
    }
}
