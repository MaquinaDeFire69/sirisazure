<?php

namespace App\Http\Controllers\Admin\InformeQuincenal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Institucion;
use App\Models\Periodo;
use App\Models\Acuse;
use Carbon\Carbon;

class InformeEnteController extends Controller
{
    public function index(Request $request)
    {
        
    $anios = Periodo::distinct()->orderBy('ejercicio', 'desc')->pluck('ejercicio');

        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];

        $proveedores = Institucion::orderBy('nombre')->get();

        $informes = collect();
        $cards = [
            ['color' => 'warning', 'label' => 'Porcentaje de cumplimiento', 'valor' => '0%'],
            ['color' => 'info', 'label' => 'Reportes a tiempo', 'valor' => '0'],
            ['color' => 'primary', 'label' => 'Reportes extemporáneos', 'valor' => '0'],
        ];

        if ($request->filled('proveedor')) {
            $data = Acuse::with(['periodo', 'institucion'])
                ->where('institucion_id', $request->proveedor)
                ->when($request->filled('anio'), fn($q) =>
                    $q->whereHas('periodo', fn($p) => $p->where('ejercicio', $request->anio))
                )
                ->when($request->filled('mes'), fn($q) =>
                    $q->whereHas('periodo', fn($p) => $p->where('mes', $request->mes))
                )
                ->get();

            $informes = $data->map(function ($acuse) {
                $esExtemporaneo = $acuse->fecha_reporte_acuse > $acuse->periodo->fecha_reporte_final;

                return [
                    'periodo'   => $acuse->periodo->descripcion,
                    'registros' => $acuse->total_registros,
                    'fecha'     => Carbon::parse($acuse->fecha_reporte_acuse)->format('d/m/Y'),
                    'estatus'   => $esExtemporaneo ? 'Extemporáneo' : 'Normal',
                ];
            });

            $total  = $informes->count();
            $ext    = $informes->where('estatus', 'Extemporáneo')->count();
            $normal = $total - $ext;

            $cards[0]['valor'] = $total > 0 ? round(($normal / $total) * 100) . '%' : '0%';
            $cards[1]['valor'] = $normal;
            $cards[2]['valor'] = $ext;
        }

        return view('admin.informeQuincenal.entepublico', compact(
            'anios', 'meses', 'proveedores', 'informes', 'cards'
        ));
    }
}