<?php

namespace App\Http\Controllers\Admin\PanelInformativo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Institucion;
use App\Models\Periodo;
use App\Models\Acuse;
use Carbon\Carbon;

class PanelInformativoController extends Controller
{
    public function index()
    {
        //Se obtiene la fecha del dia de hoy
        $hoy = Carbon::now()->format('Y-m-d');

        //Obtenemos el perido vigente activo
        $periodoActivo = Periodo::where('fecha_reporte_inicial', '<=', $hoy)
                                ->where('fecha_reporte_final', '>=', $hoy)
                                ->where('estatus', '=', 1)
                                ->first();

        //Validamos en caso de que la consulta no haya devuelto algun periodo
        $periodoVigente = $periodoActivo ? $periodoActivo->descripcion : 'Sin periodo activo';

        //Realizo las consulta para obtener el total de entes
        $totalEntes = Institucion::where('estatus', 1)->count();

        //Realizo las consulta para obtener el total de entes que reporta faltas graves y no graves
        $totalEntesGravesNoGraves = Institucion::where('estatus', 1)->where('ambito_competencia',1)->count();

        //Realizo las consulta para obtener datos de los entes que reporta faltas graves y no graves
        $entesGravesNoGraves = Institucion::where('estatus', 1)->where('ambito_competencia',1)->get();

        //Realizo las consulta para obtener el total de entes que reporta faltas no graves
        $totalEntesNoGraves = Institucion::where('estatus', 1)->where('ambito_competencia',0)->count();

        //Realizo las consulta para obtener datos de los entes que reporta faltas no graves
        $entesNoGraves = Institucion::where('estatus', 1)->where('ambito_competencia',0)->get();


        $entesEnTiempo=0;
        $detallesAvance = collect();
        if ($periodoActivo)
        {//Inicio IF si hay un periodo activo

            foreach ($entesGravesNoGraves as $entegng)
            {//inicio foreach para recorrer las instituciones que reportan faltas graves y no graves

                $totalAcuseEntegng=Acuse::where('institucion_id','=',$entegng->id)->where('periodo_id','=',$periodoActivo->id)->count();

                if ( ($totalAcuseEntegng>0) && ($totalAcuseEntegng===2) )
                   $entesEnTiempo++;

            }//fin foreach para recorrer las instituciones que reportan faltas graves y no graves

            foreach ($entesNoGraves as $enteng)
            {//inicio foreach para recorrer las instituciones que reportan faltas no graves

                $totalAcuseEnteng=Acuse::where('institucion_id','=',$enteng->id)->where('periodo_id','=',$periodoActivo->id)->count();

                if ( ($totalAcuseEnteng>0) && ($totalAcuseEnteng===1) )
                   $entesEnTiempo++;

            }//fin foreach para recorrer las instituciones que reportan faltas no graves

            $detallesAvance = Acuse::with('institucion')
                ->where('periodo_id', $periodoActivo->id)
                ->get()
                ->map(function ($acuse) {
                    $fechaBase = $acuse->fecha_reporte_acuse;

                    $fechaEnvio = $fechaBase ? Carbon::parse($fechaBase)->format('Y-m-d') : 'Sin fecha';

                    // Leemos directamente el valor de la base de datos: 1 = Normal, 2 = Extemporáneo
                    $estatus = $acuse->estado_reporte_acuse == 2 ? 'Extemporáneo' : 'Normal';
                    $color = $acuse->estado_reporte_acuse == 2 ? 'warning' : 'success';
                    $ambito = $acuse->tipo_acuse== 1 ? 'SG' : 'OIC';

                    return (object) [
                        'nombre_ente' => $acuse->institucion ? $acuse->institucion->nombre : 'Ente no registrado',
                        'fecha_envio' => $fechaEnvio,
                        'estatus' => $estatus,
                        'color' => $color,
                        'reporta' => $ambito
                    ];
                });

        }//Fin IF si hay un periodo activo

        $entesOmisos = $totalEntes - $entesEnTiempo;
        $entesOmisos = $entesOmisos < 0 ? 0 : $entesOmisos;

        $porcentajeAvance = ( ($totalEntesGravesNoGraves*2)+$totalEntesNoGraves) > 0 ? round(($entesEnTiempo / ($totalEntesGravesNoGraves+$totalEntesNoGraves)) * 100, 2) : 0;

        return view('admin.panelInformativo.index', compact(
            'periodoVigente',
            'totalEntes',
            'entesEnTiempo',
            'entesOmisos',
            'porcentajeAvance',
            'detallesAvance'
        ));
    }

    public function create()
    {
        return view('admin.panelInformativo.create');
    }

    public function store(Request $request)
    {

    }

    public function show($id)
    {
        return view('admin.panelInformativo.show', compact('id'));
    }

    public function edit($id)
    {
        return view('admin.panelInformativo.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {

    }

    public function destroy($id)
    {

    }
}