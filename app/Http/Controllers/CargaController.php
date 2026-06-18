<?php

namespace App\Http\Controllers;

use App\Models\Carga;
use Illuminate\Http\Request;

class CargaController extends Controller
{
    public function exportar(Request $request)
    {
        $cargas = Carga::with('volquete')

            ->when($request->search, function ($query) use ($request) {

                $query->where(function ($q) use ($request) {

                    $q->where('material', 'like', "%{$request->search}%")
                    ->orWhere('observaciones', 'like', "%{$request->search}%")
                    ->orWhereHas('volquete', function ($v) use ($request) {

                        $v->where(
                            'placa',
                            'like',
                            "%{$request->search}%"
                        );

                    });

                });

            })

            ->when($request->volquete, function ($query) use ($request) {

                $query->where(
                    'volquete_id',
                    $request->volquete
                );

            })

            ->when($request->fechaInicio, function ($query) use ($request) {

                $query->whereDate(
                    'fecha_hora',
                    '>=',
                    $request->fechaInicio
                );

            })

            ->when($request->fechaFin, function ($query) use ($request) {

                $query->whereDate(
                    'fecha_hora',
                    '<=',
                    $request->fechaFin
                );

            })

            ->orderBy('fecha_hora', 'desc')
            ->get();

        return response()
            ->view('export.cargas', compact('cargas'))
            ->header(
                'Content-Type',
                'application/vnd.ms-excel'
            )
            ->header(
                'Content-Disposition',
                'attachment; filename=cargas_' . now()->format('Ymd_His') . '.xls'
            );
    }
}
