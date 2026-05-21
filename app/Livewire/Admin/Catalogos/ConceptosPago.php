<?php

namespace App\Livewire\Admin\Catalogos;

use App\Models\ConceptoPago;
use Livewire\Component;

class ConceptosPago extends Component
{
    public string $nombre          = '';
    public string $monto_sugerido  = '0.00';
    public string $buscar          = '';
    public ?int   $editandoId      = null;
    public bool   $mostrarForm     = false;

    protected array $rules = [
        'nombre'         => 'required|min:2|max:100',
        'monto_sugerido' => 'required|numeric|min:0',
    ];

    protected array $messages = [
        'nombre.required'         => 'El nombre es obligatorio.',
        'monto_sugerido.required' => 'El monto es obligatorio.',
        'monto_sugerido.numeric'  => 'Ingresa un monto válido.',
        'monto_sugerido.min'      => 'El monto no puede ser negativo.',
    ];

    public function abrirCrear(): void
    {
        $this->reset(['nombre', 'monto_sugerido', 'editandoId']);
        $this->monto_sugerido = '0.00';
        $this->mostrarForm    = true;
    }

    public function editar(int $id): void
    {
        $concepto = ConceptoPago::findOrFail($id);
        $this->editandoId     = $concepto->id;
        $this->nombre         = $concepto->nombre;
        $this->monto_sugerido = (string) $concepto->monto_sugerido;
        $this->mostrarForm    = true;
    }

    public function guardar(): void
    {
        $this->validate();

        if ($this->editandoId) {
            ConceptoPago::findOrFail($this->editandoId)->update([
                'nombre'         => $this->nombre,
                'monto_sugerido' => $this->monto_sugerido,
            ]);
        } else {
            ConceptoPago::create([
                'nombre'         => $this->nombre,
                'monto_sugerido' => $this->monto_sugerido,
            ]);
        }

        $this->reset(['nombre', 'monto_sugerido', 'editandoId', 'mostrarForm']);
    }

    public function toggleActivo(int $id): void
    {
        $concepto = ConceptoPago::findOrFail($id);
        $concepto->update(['activo' => !$concepto->activo]);
    }

    public function cancelar(): void
    {
        $this->reset(['nombre', 'monto_sugerido', 'editandoId', 'mostrarForm']);
    }

    public function render()
    {
        return view('livewire.admin.catalogos.conceptos-pago', [
            'conceptos' => ConceptoPago::orderBy('nombre')
                ->when($this->buscar, fn ($q) => $q->where('nombre', 'like', "%{$this->buscar}%"))
                ->get(),
        ])->layout('layouts.admin', ['equipo' => \App\Models\Equipo::actual()]);
    }
}
