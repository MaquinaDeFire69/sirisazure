<?php

namespace App\Http\Controllers\Admin\Administracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Modulo;
use App\Models\Opcion;

class MenuSistemaOpcionesController extends Controller
{
    /**
     * Muestra el listado de Opciones registrados de un Módulo
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        //Obtengo el módulo
        $modulo=Modulo::find($id);

        //Obtengo el listado de opciones
        $opciones=Opcion::where('modulo_id','=',$id)->orderBy('orden','asc')->get();

        //Muestro la vista y envío los datos.
        return view('admin.administracion.modulos.opciones.listado')->with(compact('modulo','opciones','id'));
    }


    /**
     * Muestra el Formulario de registro para crear una nueva Opción.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        //Obtengo el módulo
        $modulo=Modulo::find($id);

        return view('admin.administracion.modulos.opciones.nuevo')->with(compact('modulo','id'));
    }


    /**
     * Guarda en la base de datos los datos de la Opción que provienen del formulario de registro.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,$id)
    {
        //Inicio - validación de los datos del request (formulario de registro)
        $validator = Validator::make($request->all(), [
        'nombre'=>'required|max:50',
        'vinculo'=>'required|max:255',
        'permiso'=>['max:255',Rule::unique('modulos', 'permiso'),],
        'orden'=>['required','integer','between:1,20',],
        'ambito'=>'required',
        'estatus'=>'required'
        ],[
        'nombre.required'=>'El NOMBRE de la opción es un dato obligatorio.',
        'nombre.max'=>'El NOMBRE de la opción debe contener máximo 50 caracteres.',
        'vinculo.required'=>'El VÍNCULO o RUTA que abrirá la opción es un dato obligatorio.',
        'vinculo.max'=>'El VÍNCULO o RUTA que abrirá la opción debe contener máximo 255 caracteres.',
        'permiso.max'=>'El PERMISO de la opción debe contener máximo 255 caracteres.',
        'permiso.unique'=>'El PERMISO de la opción es único.',
        'orden.required'=>'El ORDEN de la opción es un dato obligatorio.',
        'orden.integer'=>'El ORDEN de la opción debe ser un número entero.',
        'orden.between'=>'El ORDEN de la opción debe ser un número entre 1 y 20.',
        'ambito.required'=>'El AMBITO de la opción es un dato obligatorio.',
        'estatus.required'=>'El ESTATUS de la opción es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('nuevaopcion',['id'=>$id])->withErrors($validator)->withInput();
        }
        //Fin - validación de los datos del request (formulario de registro)

        //Inicio - Guardado de los datos que llegan del request en la tabla de "opciones"
        $opcion=new Opcion();
        $opcion->modulo_id=$id;
        $opcion->nombre=$request->nombre;
        $opcion->vinculo=$request->vinculo;
        $opcion->permiso=$request->permiso;
        $opcion->orden=$request->orden;
        $opcion->ambito=$request->ambito;
        $opcion->estatus=$request->estatus;
        $opcion->save();
        //Inicio - Guardado de los datos que llegan del request en la tabla de "opciones"

        //Inicio - Redirección al "listado de módulos"
        \Session::flash('success','Los datos de la opción han sido registrados');
         return redirect()->route('listadoopciones',['id'=>$id]);
    }


    /**
     * Muestra el Formulario de actualización para modificación de los datos de una Opción existente.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit($id)
    {
        //Obtengo los datos de la opción
        $opcion=Opcion::find($id);

        return view('admin.administracion.modulos.opciones.editar')->with(compact('opcion'));
    }


   /**
     * Guarda en la base de datos la actualización de los datos del Módulo que provienen del formulario de modificación.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //Inicio - validación de los datos del request (formulario de modificación)
        $validator = Validator::make($request->all(), [
        'nombre'=>'required|max:50',
        'vinculo'=>'required|max:255',
        'permiso'=>['max:255',Rule::unique('modulos', 'permiso')->ignore($id),],
        'orden'=>['required','integer','between:1,20',],
        'ambito'=>'required',
        'estatus'=>'required'
        ],[
        'nombre.required'=>'El NOMBRE de la opción es un dato obligatorio.',
        'nombre.max'=>'El NOMBRE de la opción debe contener máximo 50 caracteres.',
        'vinculo.required'=>'El VÍNCULO o RUTA que abrirá la opción es un dato obligatorio.',
        'vinculo.max'=>'El VÍNCULO o RUTA que abrirá la opción debe contener máximo 255 caracteres.',
        'permiso.max'=>'El PERMISO de la opción debe contener máximo 255 caracteres.',
        'permiso.unique'=>'El PERMISO de la opción es único.',
        'orden.required'=>'El ORDEN de la opción es un dato obligatorio.',
        'orden.integer'=>'El ORDEN de la opción debe ser un número entero.',
        'orden.between'=>'El ORDEN de la opción debe ser un número entre 1 y 20.',
        'ambito.required'=>'El AMBITO de la opción es un dato obligatorio.',
        'estatus.required'=>'El ESTATUS de la opción es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('editarmodulo',$id)->withErrors($validator)->withInput();
        }
        //Inicio - validación de los datos del request (formulario de modificación)

        //Inicio - Guardado de los datos actualizados que llegan del request en la tabla de "opciones"
        $opcion=Opcion::find($id);
        $opcion->nombre=$request->nombre;
        $opcion->vinculo=$request->vinculo;
        $opcion->permiso=$request->permiso;
        $opcion->orden=$request->orden;
        $opcion->ambito=$request->ambito;
        $opcion->estatus=$request->estatus;
        $opcion->save();
        //Fin - Guardado de los datos actualizados que llegan del request en la tabla de "opciones"

        //Inicio - Redirección al "listado de módulos"
        \Session::flash('success','¡Los datos de la opción han sido actualizados!');
        return redirect()->route('listadoopciones',['id'=>$opcion->modulo_id]);
    }


     /**
     * Elimina una Opción existente siempre y cuando se cumpland con las condiciones de eliminación .
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $opcion=Opcion::find($id);
        $modulo_id=$opcion->modulo_id;
        $nombre=$opcion->nombre; //Servirá para el guardado de información en la tabla de bitacora de acciones

        $opcion->delete();

        \Session::flash('success','¡Los datos de la opción han sido eliminados!');
        return redirect()->route('listadoopciones',['id'=>$modulo_id]);
    }

}
