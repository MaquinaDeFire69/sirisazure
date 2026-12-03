<?php
//Realizo Arturo Rangel 
namespace App\Http\Controllers\Admin\InformeQuincenal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Acuse;
use App\Models\Institucion;
use App\Models\Periodo; 

class PeriodoInformadoController extends Controller
{
    public function index(Request $request)
    {
        // 1. Obtener los periodos ordenados por fecha inicial (el más reciente primero)
        $periodos = Periodo::orderBy('fecha_inicial', 'desc')->pluck('descripcion')->toArray();

        // 2. Seleccionar el más reciente por defecto (el primero de la lista)
        $periodoDefault = !empty($periodos) ? $periodos[0] : '';
        $periodoSeleccionado = $request->get('periodo', $periodoDefault);

        // 3. Convertir periodo a fechas para el filtrado
        [$fechaInicio, $fechaFin] = $this->obtenerRangoFechas($periodoSeleccionado);

        // 4. Consultar a la BD filtrando por el rango de fechas e incluyendo las relaciones
        $acuses = Acuse::with(['institucion', 'servidorespublicos', 'personasfisicas', 'personasmorales'])
            ->whereBetween('fecha_registro_s3', [$fechaInicio, $fechaFin])
            ->get();

        // 5. Variables para cálculos estadísticos
        $totalInstituciones = Institucion::count();
        $totalInstituciones = $totalInstituciones > 0 ? $totalInstituciones : 1; 

        $aTiempo = 0;
        $extemporaneo = 0;
        $entesCollection = collect();

        // 6. Procesar los resultados
        foreach ($acuses as $acuse) {
            $totalRegistros = $acuse->total_registros;
            $esNormal = ($acuse->estado_reporte_acuse == 1);

            if ($esNormal) {
                $aTiempo++;
                $estatusTexto = 'Normal';
            } else {
                $extemporaneo++;
                $estatusTexto = 'Extemporáneo';
            }

            $entesCollection->push([
                'nombre'    => $acuse->institucion->nombre ?? 'Sin Institución',
                'registros' => $totalRegistros,
                'fecha'     => $acuse->fecha_registro_s3 ?? $acuse->created_at->format('Y-m-d'),
                'estatus'   => $estatusTexto,
            ]);
        }

        // 7. Cálculo del porcentaje de cumplimiento
        $totalReportes = $aTiempo + $extemporaneo;
        $porcentajeCumplimiento = round(($totalReportes / $totalInstituciones) * 100, 2);

        // 8. Preparar las estadísticas
        $stats = [
            [
                'color' => 'warning',
                'label' => 'Porcentaje de cumplimiento',
                'value' => $porcentajeCumplimiento . '%'
            ],
            [
                'color' => 'info',
                'label' => 'Entes públicos que reportaron a tiempo',
                'value' => $aTiempo
            ],
            [
                'color' => 'primary',
                'label' => 'Entes públicos que reportaron en extemporáneo',
                'value' => $extemporaneo
            ],
        ];

        // 9. NUEVO: Si la petición viene de Javascript (AJAX), devolvemos sólo los datos
        if ($request->ajax()) {
            return response()->json([
                'stats' => $stats,
                'entes' => $entesCollection
            ]);
        }

        // 10. Si es una carga de página normal, devolvemos la vista completa
        return view('admin.informeQuincenal.periodo', [
            'periodos'            => $periodos,
            'periodoSeleccionado' => $periodoSeleccionado,
            'stats'               => $stats,
            'entes'               => $entesCollection
        ]);
    }

    private function obtenerRangoFechas($periodo)
    {
        // Si el periodo está vacío (ej. base de datos sin periodos), retorna un rango seguro por defecto
        if (empty($periodo)) {
            return [date('Y-m-01'), date('Y-m-t')];
        }

        $meses = [
            'enero'      => '01',
            'febrero'    => '02',
            'marzo'      => '03',
            'abril'      => '04',
            'mayo'       => '05',
            'junio'      => '06',
            'julio'      => '07',
            'agosto'     => '08',
            'septiembre' => '09',
            'octubre'    => '10',
            'noviembre'  => '11',
            'diciembre'  => '12',
        ];

        // Conversión de texto a fecha con validación[cite: 3]
        if (preg_match('/(\d{2}) AL (\d{2}) (\w+) de (\d{4})/', $periodo, $matches)) {
            $diaInicio = $matches[1];
            $diaFin    = $matches[2];
            $mesTexto  = strtolower($matches[3]);
            $mes       = $meses[$mesTexto] ?? '01'; // Fallback a 01 si no encuentra el mes
            $anio      = $matches[4];

            $fechaInicio = "$anio-$mes-$diaInicio";
            $fechaFin    = "$anio-$mes-$diaFin";

            return [$fechaInicio, $fechaFin];
        }

        // Si la descripción tiene un formato distinto y preg_match falla, evitamos que la app colapse
        return [date('Y-m-01'), date('Y-m-t')];
    }
}