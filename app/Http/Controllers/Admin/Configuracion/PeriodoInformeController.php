<?php

namespace App\Http\Controllers\Admin\Configuracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Periodo;
use App\Models\PlazosPeriodo;

class PeriodoInformeController extends Controller
{
    public function index()
    {
        //Obtengo el año actual
        $anioActual=date("Y");

        //Obtengo el listado de Plazos informes
        $periodos=Periodo::where('ejercicio', '=', $anioActual)->orderByDesc('mes')->orderByDesc('quincena')->get();

        //Muestro la vista y envío los datos.
        return view('admin.configuracion.periodoInforme.listado')->with(compact('periodos'));
    }


    /**
     * Muestra el Formulario de actualización para modificación de los datos de un Periodos existente.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit($id)
    {
        //Obtengo los años de la tabla plazos_periodos sin repetir alguno
        $aniosejercicios=PlazosPeriodo::select('anio_aplicacion')->distinct()->orderBy('anio_aplicacion', 'asc')->pluck('anio_aplicacion');

        //Obtengo los datos del periodo
        $periodo=Periodo::find($id);

        return view('admin.configuracion.periodoInforme.editar')->with(compact('periodo','aniosejercicios'));
    }


   /**
     * Guarda en la base de datos la actualización de los datos del Periodo que provienen del formulario de modificación.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //Inicio - validación de los datos del request (formulario de modificación)
        $validator = Validator::make($request->all(), [
        'fecha_reporte_final'=>'required|date_format:Y-m-d',
        'estatus'=>'required'
        ],[
        'fecha_reporte_final.required'=>'La FECHA REPORTE FINAL del periodo es un dato obligatorio.',
        'fecha_reporte_final.date_format'=>'La FECHA REPORTE FINAL debe ser una fecha valida AAAA-MM-DD.',
        'estatus.required'=>'El ESTATUS del plazo es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('editarperiodoinforme',$id)->withErrors($validator)->withInput();
        }
        //Fin - validación de los datos del request (formulario de modificación)

        //Inicio - Guardado de los datos actualizados que llegan del request en la tabla de "periodos"
        $periodo=Periodo::find($id);
        $periodo->fecha_reporte_final=$request->fecha_reporte_final;
        $periodo->estatus=$request->estatus;
        $periodo->save();
        //Fin - Guardado de los datos actualizados que llegan del request en la tabla de "periodos"

        //Inicio - Redirección al "listado de módulos"
        \Session::flash('success','¡Los datos del periodo han sido actualizados!');
        return redirect()->route('configuracion.periodo-informe');
    }

}