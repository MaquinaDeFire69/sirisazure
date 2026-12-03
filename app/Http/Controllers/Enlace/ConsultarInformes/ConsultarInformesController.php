<?php

namespace App\Http\Controllers\Enlace\ConsultarInformes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Acuse;
use App\Models\Periodo;

class ConsultarInformesController extends Controller
{
    public function index(Request $request)
    {
        // 1. Extraemos SOLO los años que tienen acuses para la institución del usuario actual
        // (Al consultar desde Acuse, Laravel aplica automáticamente el filtro de tu institución)
        $ejercicios_disponibles = Acuse::join('sirisdb.periodos', 'sirisdb.acuses.periodo_id', '=', 'sirisdb.periodos.id')
            ->select('sirisdb.periodos.ejercicio as ejercicio')
            ->distinct()
            ->orderBy('ejercicio', 'desc')
            ->pluck('ejercicio');

        // 2. Extraemos SOLO los meses que tienen acuses para la institución del usuario actual
        $meses_bd = Acuse::join('sirisdb.periodos', 'sirisdb.acuses.periodo_id', '=', 'sirisdb.periodos.id')
            ->select('sirisdb.periodos.mes as mes')
            ->distinct()
            ->orderBy('mes', 'asc')
            ->pluck('mes');
        
        $mapa_meses = [
            1 => 'ENERO', 2 => 'FEBRERO', 3 => 'MARZO', 4 => 'ABRIL',
            5 => 'MAYO', 6 => 'JUNIO', 7 => 'JULIO', 8 => 'AGOSTO',
            9 => 'SEPTIEMBRE', 10 => 'OCTUBRE', 11 => 'NOVIEMBRE', 12 => 'DICIEMBRE'
        ];
        
        $meses_disponibles = [];
        foreach ($meses_bd as $mes) {
            if(isset($mapa_meses[$mes])) {
                $meses_disponibles[] = $mapa_meses[$mes];
            }
        }

        // 3. Capturamos los filtros de la URL
        $ejercicio_filtro = $request->input('ejercicio'); 
        $periodo_filtro = $request->input('periodo');     

        $query = Acuse::with(['institucion', 'periodo']);

        // 4. Aplicar filtro por AÑO
        if ($ejercicio_filtro) {
            $query->whereHas('periodo', function($q) use ($ejercicio_filtro) {
                $q->where('ejercicio', $ejercicio_filtro); 
            });
        }

        // 5. Aplicar filtro por MES
        if ($periodo_filtro) {
            $mes_numero = array_search(strtoupper($periodo_filtro), $mapa_meses);
            if ($mes_numero) {
                $query->whereHas('periodo', function($q) use ($mes_numero) {
                    $q->where('mes', $mes_numero);
                });
            }
        }

        $informes = $query->orderBy('id', 'desc')->get();

        return view('enlace.consultarInformes.index', compact('informes', 'ejercicios_disponibles', 'meses_disponibles'));
    }
}