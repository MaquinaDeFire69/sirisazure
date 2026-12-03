<?php

namespace App\Http\Controllers\Admin\Administracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Modulo;

class MenuSistemaModulosController extends Controller
{

    /**
     * Muestra el listado de Módulos registrados
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //Obtengo el listado de Módulos
        $modulos=Modulo::orderBy('orden','asc')->get();

        //Muestro la vista y envío los datos.
        return view('admin.administracion.modulos.listado')->with(compact('modulos'));
    }


    /**
     * Muestra el Formulario de registro para crear un nuevo Módulo.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.administracion.modulos.nuevo');
    }


    /**
     * Guarda en la base de datos los datos del Módulo que provienen del formulario de registro.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //Inicio - validación de los datos del request (formulario de registro)
        $validator = Validator::make($request->all(), [
        'nombre'=>'required|max:25',
        'vinculo'=>'max:255',
        'icono'=>'required|max:100',
        'permiso'=>['max:255',Rule::unique('modulos', 'permiso'),],
        'orden'=>['required','integer','between:1,20',Rule::unique('modulos', 'orden'),],
        'tipo'=>'required',
        'ambito'=>'required',
        'estatus'=>'required'
        ],[
        'nombre.required'=>'El NOMBRE del módulo es un dato obligatorio.',
        'nombre.max'=>'El NOMBRE del módulo debe contener máximo 25 caracteres.',
        'vinculo.max'=>'El VÍNCULO o RUTA que abrirá el módulo debe contener máximo 255 caracteres.',
        'icono.required'=>'El ICONO es un dato obligatorio.',
        'icono.max'=>'El ICONO debe contener máximo 100 caracteres.',
        'permiso.max'=>'El PERMISO del módulo debe contener máximo 255 caracteres.',
        'permiso.unique'=>'El PERMISO del módulo es único.',
        'orden.required'=>'El ORDEN del módulo es un dato obligatorio.',
        'orden.integer'=>'El ORDEN del módulo debe ser un número entero.',
        'orden.between'=>'El ORDEN del módulo debe ser un número entre 1 y 20.',
        'orden.unique'=>'El ORDEN del módulo no debe repetirse.',
        'tipo.required'=>'El TIPO de módulo es un dato obligatorio.',
        'ambito.required'=>'El AMBITO del módulo es un dato obligatorio.',
        'estatus.required'=>'El ESTATUS del módulo es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('nuevomodulo')->withErrors($validator)->withInput();
        }
        //Fin - validación de los datos del request (formulario de registro)

        //Inicio - Guardado de los datos que llegan del request en la tabla de "modulos"
        $modulo=new Modulo();
        $modulo->nombre=$request->nombre;
        $modulo->vinculo=$request->vinculo;
        $modulo->icono=$request->icono;
        $modulo->permiso=$request->permiso;
        $modulo->orden=$request->orden;
        $modulo->tipo=$request->tipo;
        $modulo->ambito=$request->ambito;
        $modulo->estatus=$request->estatus;
        $modulo->save();
        //Inicio - Guardado de los datos que llegan del request en la tabla de "modulos"

        //Inicio - Redirección al "listado de módulos"
        \Session::flash('success','Los datos del módulo han sido registrados');
         return redirect()->route('listadomodulos');
    }


    /**
     * Muestra el Formulario de actualización para modificación de los datos de un Módulo existente.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit($id)
    {
        //Obtengo los datos del módulo
        $modulo=Modulo::find($id);

        return view('admin.administracion.modulos.editar')->with(compact('modulo'));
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
        'nombre'=>'required|max:25',
        'vinculo'=>'max:255',
        'icono'=>'required|max:100',
        'permiso'=>['max:255',Rule::unique('modulos', 'permiso')->ignore($id),],
        'orden'=>['required','integer','between:1,20',Rule::unique('modulos', 'orden')->ignore($id),],
        'tipo'=>'required',
        'ambito'=>'required',
        'estatus'=>'required'
        ],[
        'nombre.required'=>'El NOMBRE del módulo es un dato obligatorio.',
        'nombre.max'=>'El NOMBRE del módulo debe contener máximo 25 caracteres.',
        'vinculo.max'=>'El VÍNCULO o RUTA que abrirá el módulo debe contener máximo 255 caracteres.',
        'icono.required'=>'El ICONO es un dato obligatorio.',
        'icono.max'=>'El ICONO debe contener máximo 100 caracteres.',
        'permiso.max'=>'El PERMISO del módulo debe contener máximo 255 caracteres.',
        'permiso.unique'=>'El PERMISO del módulo es único.',
        'orden.required'=>'El ORDEN del módulo es un dato obligatorio.',
        'orden.integer'=>'El ORDEN del módulo debe ser un número entero.',
        'orden.between'=>'El ORDEN del módulo debe ser un número entre 1 y 20.',
        'orden.unique'=>'El ORDEN del módulo no debe repetirse.',
        'tipo.required'=>'El TIPO de módulo es un dato obligatorio.',
        'ambito.required'=>'El AMBITO del módulo es un dato obligatorio.',
        'estatus.required'=>'El ESTATUS del módulo es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('editarmodulo',$id)->withErrors($validator)->withInput();
        }
        //Inicio - validación de los datos del request (formulario de modificación)

        //Inicio - Guardado de los datos actualizados que llegan del request en la tabla de "modulos"
        $modulo=Modulo::find($id);
        $modulo->nombre=$request->nombre;
        $modulo->vinculo=$request->vinculo;
        $modulo->icono=$request->icono;
        $modulo->permiso=$request->permiso;
        $modulo->orden=$request->orden;
        $modulo->tipo=$request->tipo;
        $modulo->ambito=$request->ambito;
        $modulo->estatus=$request->estatus;
        $modulo->save();
        //Fin - Guardado de los datos actualizados que llegan del request en la tabla de "modulos"

        //Inicio - Redirección al "listado de módulos"
        \Session::flash('success','¡Los datos del módulo han sido actualizados!');
        return redirect()->route('listadomodulos');
    }


     /**
     * Elimina un Módulo existente siempre y cuando se cumplan con las condiciones de eliminación.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $modulo=Modulo::find($id);
        $nombre=$modulo->nombre; //Servirá para el guardado de información en la tabla de bitacora de acciones

        $modulo->delete();

        \Session::flash('success','¡Los datos del módulo han sido eliminados!');
        return redirect()->route('listadomodulos');
    }

}
