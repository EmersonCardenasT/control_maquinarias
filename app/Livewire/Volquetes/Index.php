<?php

namespace App\Livewire\Volquetes;

use Livewire\Component;
use App\Models\Volquetes;
use Flux\Flux;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $deleteId;
    public $deletePlaca;

    public $placa;
    public $color;
    public $marca; 
    public $estado = 1;
    public $searchPlaca = '';

    public function confirmarEliminacion($id)
    {
        $volquete = Volquetes::findOrFail($id);

        $this->deleteId = $volquete->id;
        $this->deletePlaca = $volquete->placa;
    }

    public function eliminar()
    {
        $volquete = Volquetes::findOrFail($this->deleteId);
        if($volquete){
            $volquete->delete();
            
            session()->flash(
                'success',
                'Volquete eliminado correctamente.'
            );
            Flux::modal('delete-profile')->close();

        } else {
            session()->flash(
                'error',
                'Volquete no encontrado.'
            );
        } 
        
        $this->reset([
            'deleteId',
            'deletePlaca'
        ]);
    }

    public function guardar()
    {
        $datos = $this->validate([
            'placa' => 'required|string|max:10',
            'color' => 'nullable|string|max:50',
            'marca' => 'nullable|string|max:100',
            'estado' => 'required|integer',
        ]);

        $volquete = Volquetes::create($datos);
        if($volquete){
            // $this->emit('success', 'volquete creado correctamente.');
            session()->flash('success', 'Volquete creado correctamente.');
            $this->placa = '';
            $this->color = '';
            $this->marca = ''; 
            $this->reset([
                'placa',
                'color',
                'marca', 
            ]);
            Flux::modal('register-volquete')->close();
        }
    }

    public function updatedSearchPlaca()
    {
        $this->resetPage();
    }

    public function render()
    {
        $volquetes = Volquetes::query()
            ->when($this->searchPlaca, function ($query) {
                $query->where('placa', 'like', '%' . $this->searchPlaca . '%');
            })
            ->paginate(10);

        return view('livewire.volquetes.index', compact('volquetes'));
    }
}
