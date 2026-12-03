<?php

namespace App\Http\Controllers\Admin\Configuracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\PlazosPeriodo;


class PlazoInformeController extends Controller
{
    public function index()
    {
        //Obtengo el listado de Plazos informes
        $plazos=PlazosPeriodo::orderByRaw('CAST(anio_aplicacion AS INTEGER) DESC')->get();
        //$plazos=PlazosPeriodo::orderByRaw("NULLIF(REGEXP_REPLACE(anio, '\D', '', 'g'), '')::integer ASC")->get();

        //Muestro la vista y envío los datos.
        return view('admin.configuracion.plazosInformes.listado')->with(compact('plazos'));
        //return view('admin.configuracion.plazosInformes.index', compact('plazos'));
    }


    /**
     * Muestra el Formulario de registro para crear un nuevo Plazo.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.configuracion.plazosInformes.nuevo');
    }


    /**
     * Guarda en la base de datos los datos del Plazo que provienen del formulario de registro.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //Obtenemos el año más alto registrado actualmente en la base de datos, si esta vacía usamos 2019 como base.
        $ultimoAnio=(int) PlazosPeriodo::max('anio_aplicacion') ?? 2019;

        //Inicio - validación de los datos del request (formulario de registro)
        $validator=Validator::make($request->all(), [
        'anio_aplicacion'=>'required|integer|digits:4|gt:'.$ultimoAnio,
        'plazo_dias'=>'required|integer|between:1,99',
        'estatus'=>'required'
        ],[
        'anio_aplicacion.required'=>'El EJERCICIO es un dato obligatorio.',
        'anio_aplicacion.integer'=>'El EJERCICIO debe ser un dato númerico.',
        'anio_aplicacion.digits'=>'El EJERCICIO debe contener 4 digitos.',
        'anio_aplicacion.gt'=>'El EJERCICIO debe ser mayor al último año registrado ('.$ultimoAnio.').',
        'plazo_dias.required'=>'El PLAZO EN DÍAS es un dato obligatorio.',
        'plazo_dias.integer'=>'El PLAZO EN DÍAS debe ser un dato númerico.',
        'plazo_dias.between'=>'El PLAZO EN DÍAS debe ser un valor entre 1 y 99.',
        'estatus.required'=>'El ESTATUS del plazo es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('nuevoplazoinforme')->withErrors($validator)->withInput();
        }
        //Fin - validación de los datos del request (formulario de registro)

        //Ponemos inactivos los plazos que anteriormente fueron registrados
        $actualizarPlazos=PlazosPeriodo::where('estatus','=','1')->update(['estatus' => '0']);

        //Inicio - Guardado de los datos que llegan del request en la tabla de "plazos_periodos"
        $plazo=new PlazosPeriodo();
        $plazo->anio_aplicacion=$request->anio_aplicacion;
        $plazo->plazo_dias=$request->plazo_dias;
        $plazo->estatus=$request->estatus;
        $plazo->save();
        //Inicio - Guardado de los datos que llegan del request en la tabla de "plazos_periodos"

        //Inicio - Redirección al "listado de plazos informes"
        \Session::flash('success','Los datos del plazo han sido registrados');
         return redirect()->route('configuracion.plazo-informe');
    }


    /**
     * Muestra el Formulario de actualización para modificación de los datos de un Plazo existente.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit($id)
    {
        //Obtengo los datos del plazo
        $plazo=PlazosPeriodo::find($id);

        return view('admin.configuracion.plazosInformes.editar')->with(compact('plazo'));
    }


   /**
     * Guarda en la base de datos la actualización de los datos del Plazo que provienen del formulario de modificación.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $periodoActual = PlazosPeriodo::findOrFail($id);

        //Buscamos el año del registro anterior (el ID más alto que sea menor al actual)
        $registroAnterior = PlazosPeriodo::where('id', '<', $id)->orderBy('id', 'desc')->first();

        // Si no hay un registro anterior (es el primer registro de todos), la base es 2019
        $limiteInferior = $registroAnterior ? (int)$registroAnterior->anio_aplicacion : 2019;

        //Inicio - validación de los datos del request (formulario de modificación)
        $validator = Validator::make($request->all(), [
        'anio_aplicacion' => 'required|integer|digits:4|gt:'.$limiteInferior.'|unique:plazos_periodos,anio_aplicacion,'.$id,
        'plazo_dias'=>'required|integer|between:1,99',
        'estatus'=>'required'
        ],[
        'anio_aplicacion.required'=>'El EJERCICIO es un dato obligatorio.',
        'anio_aplicacion.integer'=>'El EJERCICIO debe ser un dato númerico.',
        'anio_aplicacion.digits'=>'El EJERCICIO debe contener 4 digitos.',
        'anio_aplicacion.gt'=> 'El EJERCICIO debe ser mayor al último año registrado ('.$limiteInferior.').',
        'anio_aplicacion.unique' => 'El EJERCICIO ya está registrado, proporcione otro año a registrar.',
        'plazo_dias.required'=>'El PLAZO EN DÍAS es un dato obligatorio.',
        'plazo_dias.integer'=>'El PLAZO EN DÍAS debe ser un dato númerico.',
        'plazo_dias.between'=>'El PLAZO EN DÍAS debe ser un valor entre 1 y 99.',
        'estatus.required'=>'El ESTATUS del plazo es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('editarplazoinforme',$id)->withErrors($validator)->withInput();
        }
        //Fin - validación de los datos del request (formulario de modificación)

        //Inicio - Guardado de los datos actualizados que llegan del request en la tabla de "plazos_periodos"
        $plazo=PlazosPeriodo::find($id);
        $plazo->anio_aplicacion=$request->anio_aplicacion;
        $plazo->plazo_dias=$request->plazo_dias;
        $plazo->estatus=$request->estatus;
        $plazo->save();
        //Fin - Guardado de los datos actualizados que llegan del request en la tabla de "plazos_periodos"

        //Inicio - Redirección al "listado de módulos"
        \Session::flash('success','¡Los datos del plazo han sido actualizados!');
        return redirect()->route('configuracion.plazo-informe');
    }

}