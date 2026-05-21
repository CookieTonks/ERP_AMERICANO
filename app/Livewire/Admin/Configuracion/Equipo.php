<?php

namespace App\Livewire\Admin\Configuracion;

use App\Models\Equipo as EquipoModel;
use Livewire\Component;
use Livewire\WithFileUploads;

class Equipo extends Component
{
    use WithFileUploads;

    public string  $nombre           = '';
    public string  $color_primario   = '#1a3a5c';
    public string  $color_secundario = '#e8b400';
    public string  $color_acento     = '#ffffff';
    public         $logo             = null;
    public ?string $logoActual       = null;

    protected array $rules = [
        'nombre'           => 'required|min:2|max:150',
        'color_primario'   => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        'color_secundario' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        'color_acento'     => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        'logo'             => 'nullable|image|max:2048',
    ];

    protected array $messages = [
        'nombre.required'        => 'El nombre del equipo es obligatorio.',
        'color_primario.regex'   => 'Color inválido. Usa formato #RRGGBB.',
        'color_secundario.regex' => 'Color inválido. Usa formato #RRGGBB.',
        'color_acento.regex'     => 'Color inválido. Usa formato #RRGGBB.',
        'logo.image'             => 'El archivo debe ser una imagen.',
        'logo.max'               => 'La imagen no debe superar 2 MB.',
    ];

    public function mount(): void
    {
        $equipo = EquipoModel::actual();
        $this->nombre           = $equipo->nombre;
        $this->color_primario   = $equipo->color_primario;
        $this->color_secundario = $equipo->color_secundario;
        $this->color_acento     = $equipo->color_acento;
        $this->logoActual       = $equipo->logo;
    }

    public function guardar(): void
    {
        $this->validate();

        $equipo = EquipoModel::actual();
        $datos  = [
            'nombre'           => $this->nombre,
            'color_primario'   => $this->color_primario,
            'color_secundario' => $this->color_secundario,
            'color_acento'     => $this->color_acento,
        ];

        if ($this->logo) {
            $datos['logo'] = $this->logo->store('equipo', 'public');
            $this->logoActual = $datos['logo'];
            $this->logo = null;
        }

        $equipo->update($datos);
        EquipoModel::limpiarCache();
        $this->dispatch('toast', type: 'exito', message: 'Cambios guardados correctamente.');
    }

    public function render()
    {
        return view('livewire.admin.configuracion.equipo')
            ->layout('layouts.admin', ['equipo' => EquipoModel::actual()]);
    }
}
