<?php

namespace App\Http\Controllers\Admin\Administracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Modulo;
use App\Models\Opcion;

class UsuariosSistemaController extends Controller
{

    /**
     * Muestra el listado de Usuarios de sistema (tipo administrador) registrados
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //Obtengo el listado de Usuarios de sistema
        $usuarios=User::where('id','!=',1)->where('tipo','=',1)->get();

        //Muestro la vista y envío los datos.
        return view('admin.administracion.usuarios.listado')->with(compact('usuarios'));
    }


    /**
     * Muestra el Formulario de registro para crear un nuevo Usuario.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.administracion.usuarios.nuevo');
    }


    /**
     * Guarda en la base de datos los datos del Usuario que provienen del formulario de registro.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //Inicio - validación de los datos del request (formulario de registro)
        $validator = Validator::make($request->all(), [
        'name'=>'required|max:255',
        'email'=>'required|max:255|unique:users,email',
        'password'=>'required|min:8|max:255',
        'estatus'=>'required'
        ],[
        'name.required'=>'El NOMBRE del usuario es un dato obligatorio.',
        'name.max'=>'El NOMBRE del usuario debe contener máximo 255 caracteres.',
        'email.required'=>'El CORREO ELECTRÓNICO del usuario es un dato obligatorio.',
        'email.max'=>'El CORREO ELECTRÓNICO del usuario debe contener máximo 255 caracteres.',
        'email.unique'=>'El CORREO ELECTRÓNICO del usuario debe ser unico para cada usuario.',
        'password.required'=>'La CONTRASEÑA del usuario es un dato obligatorio.',
        'password.min'=>'La CONTRASEÑA del usuario debe contener minimo 8 caracteres.',
        'password.max'=>'La CONTRASEÑA del usuario debe contener máximo 255 caracteres.',
        'estatus.required'=>'El ESTATUS del usuario es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('nuevousuario')->withErrors($validator)->withInput();
        }
        //Fin - validación de los datos del request (formulario de registro)

        //Inicio - Guardado de los datos que llegan del request en la tabla de "users"
        $usuario=new User();
        $usuario->name=$request->name;
        $usuario->email=$request->email;
        $usuario->password=Hash::make($request->password);
        $usuario->tipo=1;
        $usuario->estatus=$request->estatus;
        $usuario->save();
        //Inicio - Guardado de los datos que llegan del request en la tabla de "users"

        //Inicio - Redirección al "listado de módulos"
        \Session::flash('success','Los datos del usuario han sido registrados');
         return redirect()->route('listadousuarios');
    }


    /**
     * Muestra el Formulario de actualización para modificación de los datos de un Usuario existente.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit($id)
    {
        //Obtengo los datos del usuario
        $usuario=User::find($id);

        return view('admin.administracion.usuarios.editar')->with(compact('usuario'));
    }


   /**
     * Guarda en la base de datos la actualización de los datos del Usuario que provienen del formulario de modificación.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //Inicio - validación de los datos del request (formulario de modificación)
        $validator = Validator::make($request->all(), [
        'name'=>'required|max:255',
        'email'=>['required','max:255',Rule::unique('users', 'email')->ignore($id)],
        'password'=>'nullable|min:8|max:255',
        'estatus'=>'required'
        ],[
        'name.required'=>'El NOMBRE del usuario es un dato obligatorio.',
        'name.max'=>'El NOMBRE del usuario debe contener máximo 255 caracteres.',
        'email.required'=>'El CORREO ELECTRÓNICO del usuario es un dato obligatorio.',
        'email.unique'=>'El CORREO ELECTRÓNICO del usuario debe ser unico para cada usuario.',
        'email.max'=>'El CORREO ELECTRÓNICO del usuario debe contener máximo 255 caracteres.',
        'password.min'=>'La CONTRASEÑA del usuario debe contener minimo 8 caracteres.',
        'password.max'=>'La CONTRASEÑA del usuario debe contener máximo 255 caracteres.',
        'estatus.required'=>'El ESTATUS del usuario es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('editarusuario',$id)->withErrors($validator)->withInput();
        }
        //Inicio - validación de los datos del request (formulario de modificación)

        //Inicio - Guardado de los datos actualizados que llegan del request en la tabla de "users"
        $usuario=User::find($id);
        $usuario->name=$request->name;
        $usuario->email=$request->email;

        if ( isset($request->password) && !Hash::check($request->password, $usuario->password) ){
            $usuario->password=Hash::make($request->password);
        }

        $usuario->estatus=$request->estatus;
        $usuario->save();
        //Fin - Guardado de los datos actualizados que llegan del request en la tabla de "users"

        //Inicio - Redirección al "listado de módulos"
        \Session::flash('success','¡Los datos del usuario han sido actualizados!');
        return redirect()->route('listadousuarios');
    }

     /**
     * Elimina un Usuario existente siempre y cuando se cumplan con las condiciones de eliminación.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $usuario=User::find($id);
        $nombre=$usuario->name; //Servirá para el guardado de información en la tabla de bitacora de acciones

        $usuario->delete();

        \Session::flash('success','¡Los datos del usuario han sido eliminados!');
        return redirect()->route('listadousuarios');
    }


    /**
     * Muestra la vista para la selección de módulos para un usuario de sistema.
     *
     * @return \Illuminate\Http\Response
     */
    public function vistaregistramodulos($id)
    {
        $usuario=User::find($id);

        $modulos = Modulo::with(['opciones' => function ($query) {
                                   $query->where('estatus', 1)
                                         ->whereIn('ambito', [1, 3])
                                         ->orderBy('orden', 'asc');
                               }])->where('estatus', 1)
                                  ->whereIn('ambito', [1, 3])
                                  ->orderBy('orden', 'asc')->get();

         return view('admin.administracion.usuarios.modulos')->with(compact('usuario','modulos'));
    }


    /**
     * Guarda en la base de datos los módulos y las opciones seleccionadas para un usuario de sistema.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function accionregistramodulos(Request $request,$id)
    {
        //Inicio - validación de los datos del request (formulario de registro)
        $validator = Validator::make($request->all(), [
        'checkModulos' => 'nullable|array',
        'checkModulos.*' => 'exists:modulos,id',
        'checkOpciones' => 'nullable|array',
        'checkModulos.*' => 'exists:opciones,id'
        ]);

        if ($validator->fails()) {
            return redirect()->route('mostrarmodulos',['id'=>$id])->withErrors($validator)->withInput();
        }
        //Fin - validación de los datos del request (formulario de registro)

        $usuario=User::find($id);
        $usuario->modulos()->sync($request->checkModulos ?? []);
        $usuario->opciones()->sync($request->checkOpciones ?? []);

        \Session::flash('success','¡Su selección ha sido registrada!');
        return redirect()->route('listadousuarios');
    }

}
