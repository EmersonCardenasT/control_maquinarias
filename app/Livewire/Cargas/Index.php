<?php

namespace App\Livewire\Cargas;

use App\Models\Carga;
use App\Models\Volquetes;
use Flux\Flux;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination;

    public $search = '';
    public $filtroVolquete = '';

    public $fechaInicio = '';
    public $fechaFin = '';

    public $deleteId;
    public $deleteCarga;

    public $volqueteSeleccionado;
    public $material = 'Ripio';

    public function confirmarEliminacion($id)
    {
        $carga = Carga::findOrFail($id);

        $this->deleteId = $carga->id;
        $this->deleteCarga = $carga->material;
    }

    public function eliminar()
    {
        $carga = Carga::findOrFail($this->deleteId);
        if($carga){
            $carga->delete();
            
            session()->flash(
                'success',
                'Carga eliminado correctamente.'
            );
            Flux::modal('delete-profile')->close();

        } else {
            session()->flash(
                'error',
                'Carga no encontrado.'
            );
        } 
        
        $this->reset([
            'deleteId',
            'deleteCarga'
        ]);
    }

    public function seleccionarVolquete($id)
    {
        Carga::create([
            'volquete_id' => $id,
            'fecha_hora' => now(),
            'material' => $this->material,
            'observaciones' => null,
        ]);

        session()->flash(
            'success',
            'Carga registrada correctamente.'
        );
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFiltroVolquete()
    {
        $this->resetPage();
    }

    public function limpiarFiltros()
    {
        $this->reset([
            'search',
            'filtroVolquete',
            'fechaInicio',
            'fechaFin',
        ]);

        $this->resetPage();
    }

    public function exportarExcel()
    {
        $cargas = Carga::with('volquete')

            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('material', 'like', '%' . $this->search . '%')
                    ->orWhere('observaciones', 'like', '%' . $this->search . '%')
                    ->orWhereHas('volquete', function ($volquete) {
                        $volquete->where('placa', 'like', '%' . $this->search . '%');
                    });
                });
            })

            ->when($this->filtroVolquete, function ($query) {
                $query->where('volquete_id', $this->filtroVolquete);
            })

            ->when($this->fechaInicio, function ($query) {
                $query->whereDate('fecha_hora', '>=', $this->fechaInicio);
            })

            ->when($this->fechaFin, function ($query) {
                $query->whereDate('fecha_hora', '<=', $this->fechaFin);
            })

            ->get();

        return response()
            ->view('export.cargas', compact('cargas'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=cargas.xls');
    }

    // EXPORTAR EXCEL
    public function exportarCsv()
    {
        $cargas = Carga::with('volquete')

            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('material', 'like', "%{$this->search}%")
                    ->orWhere('observaciones', 'like', "%{$this->search}%")
                    ->orWhereHas('volquete', function ($v) {
                        $v->where('placa', 'like', "%{$this->search}%");
                    });
                });
            })

            ->when($this->filtroVolquete, function ($query) {
                $query->where('volquete_id', $this->filtroVolquete);
            })

            ->when($this->fechaInicio, function ($query) {
                $query->whereDate('fecha_hora', '>=', $this->fechaInicio);
            })

            ->when($this->fechaFin, function ($query) {
                $query->whereDate('fecha_hora', '<=', $this->fechaFin);
            })

            ->get();

        return response()->streamDownload(function () use ($cargas) {

            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'ID',
                'PLACA',
                'MATERIAL',
                'OBSERVACIONES',
                'FECHA'
            ]);

            foreach ($cargas as $carga) {

                fputcsv($file, [
                    $carga->id,
                    $carga->volquete?->placa,
                    $carga->material,
                    $carga->observaciones,
                    $carga->fecha_hora,
                ]);
            }

            fclose($file);

        }, 'cargas.csv');
    }

    // RENDERIZMAOS VISTA
    public function render()
    {
        $volquetes = Volquetes::orderBy('placa')->get();

        $cargas = Carga::with('volquete')

            ->when($this->search, function ($query) {

                $query->where(function ($q) {

                    $q->where('material', 'like', '%' . $this->search . '%')
                    ->orWhere('observaciones', 'like', '%' . $this->search . '%')
                    ->orWhereHas('volquete', function ($volquete) {
                        $volquete->where(
                            'placa',
                            'like',
                            '%' . $this->search . '%'
                        );
                    });

                });

            })

            ->when($this->filtroVolquete, function ($query) {
                $query->where('volquete_id', $this->filtroVolquete);
            })

            ->when($this->fechaInicio, function ($query) {
                $query->whereDate(
                    'fecha_hora',
                    '>=',
                    $this->fechaInicio
                );
            })

            ->when($this->fechaFin, function ($query) {
                $query->whereDate(
                    'fecha_hora',
                    '<=',
                    $this->fechaFin
                );
            })

            ->latest('fecha_hora')
            ->paginate(10);

        return view('livewire.cargas.index', compact(
            'cargas',
            'volquetes'
        ));
    }
}
