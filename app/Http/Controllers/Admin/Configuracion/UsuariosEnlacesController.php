<?php

namespace App\Http\Controllers\Admin\Configuracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use GuzzleHttp\Client;
use App\Models\User;
use App\Models\Modulo;
use App\Models\Opcion;
use App\Models\Institucion;
use App\Models\AccesoApi;
use App\Models\VinculoApi;
use Illuminate\Support\Facades\Log;

class UsuariosEnlacesController extends Controller
{

    /**
     * Muestra el listado de Usuarios enlaces (tipo enlace) registrados
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //echo 'entre';
        //Obtengo el listado de Usuarios enlaces
        $usuarios=User::where('id','!=',1)->where('tipo','=',2)->get();

        //Muestro la vista y envío los datos.
        return view('admin.configuracion.usuarios.listado')->with(compact('usuarios'));
    }


    /**
     * Importamos los usuarios enlaces del sistema de sancionados (s3).
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
     public function importarusersAPIs3()
     {
         //Obtenemos el número de entes público registrados
         $totalEntesPublico = Institucion::count();

         //Validamos que existan entes públicos registrados
         if($totalEntesPublico>0)
         {//INICIO IF si hay entes públicos registrados

             try {
                  $token = $this->obtenerToken();
                  $vinculoApi = VinculoApi::where('estatus', '1')->where('id', 1)->first();
                  $client = new Client();

                  $peticionApi = $client->post($vinculoApi->url_api, [
                      'headers' => [
                          'Authorization' => 'Bearer ' . $token,
                          'Accept' => 'application/json',
                          'Content-Type' => 'application/json',
                       ]
                  ]);

                  $respuestaApi = $peticionApi->getBody()->getContents();
                  $resultadoApi = json_decode($respuestaApi, true);

                  // DIAGNÓSTICO: Si no se guardan, descomenta la siguiente línea para ver la estructura exacta:
                  //dd($resultadoApi);

                  $usuariosExternosApi = $resultadoApi['usuarios_s3'] ?? [];
                  if (is_array($usuariosExternosApi) && !empty($usuariosExternosApi))
                  {
                      $contadorNuevos=0;

                      foreach ($usuariosExternosApi as $usuarioExterno) {

                          $estatusEnlace = ($usuarioExterno['estado'] === 'active') ? 1 : 0;
                          $nombreEnlace = ($usuarioExterno['nombre'] ?? '') . ' ' . ($usuarioExterno['apellido'] ?? '');

                           $usuarioEnlace = User::firstOrNew([
                               'email' => $usuarioExterno['correo_electronico'],
                               'tipo'  => 2
                           ]);

                           if (!$usuarioEnlace->exists) {
                               $usuarioEnlace->institucion_id = $usuarioExterno['ente_publico'];
                               $usuarioEnlace->name = $nombreEnlace;
                               $usuarioEnlace->email = $usuarioExterno['correo_electronico'];
                               $usuarioEnlace->password = Hash::make($usuarioExterno['correo_electronico']);
                               $usuarioEnlace->tipo = 2;
                               $usuarioEnlace->subtipo = 2;
                               $usuarioEnlace->estatus = $estatusEnlace;
                               $usuarioEnlace->save();
                               $contadorNuevos++;
                           }
                      }

                      $mensajeExito = '¡Proceso de importación finalizado!, Se importaron '.$contadorNuevos.' usuarios';
                      return redirect()->route('listadousersenlaces')->with('success',$mensajeExito);
                  } else {
                      return redirect()->route('listadousersenlaces')->with('error','¡ERROR 400: La API no devolvió usuarios para importar!');
                  }

              } catch (\Exception $e) {
                  //Guardamos en el LOG
                  Log::error('Error al importar usuarios enlaces', [
                             'exception' => $e
                            ]);

                  //Mensaje de error
                  $mensajeVista = app()->environment('production')
                      ? 'Ocurrió un error inesperado al importar los usuarios. Por favor, inténtelo de nuevo.'
                      : 'ERROR: ' . $e->getMessage() . ' en línea ' . $e->getLine() . ' en el archivo ' . $e->getFile();

                  // Alerta detallada en sesión para que veas el error real en tu vista sin romper la pantalla
                  //return redirect()->route('listadousersenlaces')->with('error','ERROR: ' . $e->getMessage() . ' en línea ' . $e->getLine());
                 return redirect()->route('listadousersenlaces')->with('error',$mensajeVista);
              }

          }//FIN IF si hay entes públicos registrados
          else
          {//INICIO ELSE si no hay entes públicos registrados
              return redirect()->route('listadousersenlaces')->with('warning','¡IMPOSIBLE REALIZAR LA OPERACIÓN: Entes públicos no han sido importados!');
          }//FINELSE si no hay entes públicos registrados
    }


    /**
     * Validamos o verificamos que los usuarios enlaces en nuestro sistema no hayan sido eliminados del sistema de sancionados (s3) o sigan activos.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function validarusersAPIs3()
    {
        try {
             $token = $this->obtenerToken();
             $vinculoApi = VinculoApi::where('estatus', '1')->where('id', 1)->first();
             $client = new Client();

             $peticionApi = $client->post($vinculoApi->url_api, [
                 'headers' => [
                     'Authorization' => 'Bearer ' . $token,
                     'Accept' => 'application/json',
                     'Content-Type' => 'application/json',
                 ]
             ]);

             $respuestaApi = $peticionApi->getBody()->getContents();
             $resultadoApi = json_decode($respuestaApi, true);

             $usuariosExternosApi = $resultadoApi['usuarios_s3'] ?? [];

             if (is_array($usuariosExternosApi) && !empty($usuariosExternosApi))
             {
                 $contadorReactivados = 0;
                 $contadorInactivados = 0;
                 $contadorPorImportar = 0;

                 //Extraer únicamente los correos electrónicos que envía la API
                 $correosApi=[];
                 foreach ($usuariosExternosApi as $usuarioExterno) {
                     if(isset($usuarioExterno['correo_electronico'])) {
                         $correosApi[]=$usuarioExterno['correo_electronico'];
                     }
                 }

                 //DETECTAR NUEVOS: Contar cuántos correos de la API NO existen en nuestra BD
                 // Esto responde a tu necesidad de avisar cuántos faltan por importar
                 $contadorPorImportar = User::whereIn('email', $correosApi)->count();
                 $contadorPorImportar = count($correosApi) - $contadorPorImportar;

                 //BUSCAR NO ENCONTRADOS: Poner como INACTIVOS (estatus = 0) a los usuarios locales
                 //que sean tipo 2, estén activos y NO figuren en la lista de la API.
                 $contadorInactivados = User::where('tipo', 2)->where('estatus', 1)->whereNotIn('email', $correosApi)->update(['estatus' => 0]);

                 //BUSCAR ENCONTRADOS: Recorrer la API para activar a los que ya existen pero están apagados
                 foreach ($usuariosExternosApi as $usuarioExterno) {

                     $correoAPI = $usuarioExterno['correo_electronico'] ?? null;
                     if (!$correoAPI) continue;

                     $usuarioEnlace = User::where('email', $correoAPI)->where('tipo', 2)->first();

                     if ($usuarioEnlace) {
                         if ($usuarioEnlace->estatus == 0) {
                             $usuarioEnlace->estatus = 1;
                             $usuarioEnlace->save();

                             $contadorReactivados++;
                         }
                     }
                 }

                 //Configurar dinámicamente el tipo de mensaje para la Vista
                 $mensajeValidacionUsuarios='¡Proceso de validación finalizado!';
                 $mensajeValidacionUsuarios.=' ,Usuarios reactivados '.$contadorReactivados;
                 $mensajeValidacionUsuarios.=' ,Usuarios desactivados '.$contadorInactivados;

                 if ($contadorPorImportar > 0) {
                     $mensajeValidacionUsuarios.=' ,Se detectaron '.$contadorPorImportar.' usuarios pendientes por importar';
                 }

                return redirect()->route('listadousersenlaces')->with('info',$mensajeValidacionUsuarios);

            } else {
                return redirect()->route('listadousersenlaces')->with('error','¡ERROR 400: La API no devolvió usuarios para procesar!');
            }

        } catch (\Exception $e) {
            //Guardamos en el LOG
            Log::error('Error al validar usuarios enlaces', [
                             'exception' => $e
                            ]);

            //Mensaje de error
            $mensajeVista = app()->environment('production')
                 ? 'Ocurrió un error inesperado al validar los usuarios. Por favor, inténtelo de nuevo.'
                 : 'ERROR: ' . $e->getMessage() . ' en línea ' . $e->getLine() . ' en el archivo ' . $e->getFile();

            //return redirect()->route('listadousersenlaces')->with('error','ERROR: ' . $e->getMessage() . ' en línea ' . $e->getLine());
            return redirect()->route('listadousersenlaces')->with('error', $mensajeVista);
        }

    }


    /**
     * Muestra el Formulario de actualización para modificación de los datos de un Usuario enlace (usuario de tipo enlace) existente.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit($id)
    {
        //Obtengo los datos del usuario enlace
        $usuario=User::find($id);

        //Obtengo el listado de Usuarios enlaces
        $instituciones=Institucion::where('estatus','=',1)->get();

        return view('admin.configuracion.usuarios.editar')->with(compact('usuario','instituciones'));
    }


   /**
     * Guarda en la base de datos la actualización de los datos del Usuario enlace (usuario de tipo enlace) que provienen del formulario de modificación.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //Inicio - validación de los datos del request (formulario de modificación)
        $validator = Validator::make($request->all(), [
        'institucion_id'=>'required',
        'name'=>'required|max:255',
        'email'=>['required','max:255',Rule::unique('users', 'email')->ignore($id)],
        'password'=>'nullable|min:8|max:255',
        'subtipo'=>'required',
        'estatus'=>'required'
        ],[
        'institucion_id.required'=>'El ENTE PÚBLICO es un dato obligatorio.',
        'name.required'=>'El NOMBRE del usuario es un dato obligatorio.',
        'name.max'=>'El NOMBRE del usuario debe contener máximo 255 caracteres.',
        'email.required'=>'El CORREO ELECTRÓNICO del usuario es un dato obligatorio.',
        'email.unique'=>'El CORREO ELECTRÓNICO del usuario debe ser unico para cada usuario.',
        'email.max'=>'El CORREO ELECTRÓNICO del usuario debe contener máximo 255 caracteres.',
        'password.min'=>'La CONTRASEÑA del usuario debe contener minimo 8 caracteres.',
        'password.max'=>'La CONTRASEÑA del usuario debe contener máximo 255 caracteres.',
        'subtipo.required'=>'El SUBTIPO del usuario es un dato obligatorio.',
        'estatus.required'=>'El ESTATUS del usuario es un dato obligatorio.'
        ]);

        if ($validator->fails()) {
            return redirect()->route('editaruserenlace',$id)->withErrors($validator)->withInput();
        }
        //Inicio - validación de los datos del request (formulario de modificación)

        //Inicio - Guardado de los datos actualizados que llegan del request en la tabla de "users"
        $usuario=User::find($id);
        $usuario->institucion_id=$request->institucion_id;
        $usuario->name=$request->name;
        $usuario->email=$request->email;

        if ( isset($request->password) && !Hash::check($request->password, $usuario->password) ){
            $usuario->password=Hash::make($request->password);
        }

        $usuario->subtipo=$request->subtipo;
        $usuario->estatus=$request->estatus;
        $usuario->save();
        //Fin - Guardado de los datos actualizados que llegan del request en la tabla de "users"

        //Inicio - Redirección al "listado de usuarios"
        \Session::flash('success','¡Los datos del usuario enlace han sido actualizados!');
        return redirect()->route('listadousersenlaces');
    }


    /**
     * Muestra la vista para la selección de módulos para un usuario enlace.
     *
     * @return \Illuminate\Http\Response
     */
    public function vistaregistramodulos($id)
    {
        $usuario=User::find($id);

        $modulos = Modulo::with(['opciones' => function ($query) {
                                   $query->where('estatus', 1)
                                         ->whereIn('ambito', [1, 2])
                                         ->orderBy('orden', 'asc');
                               }])->where('estatus', 1)
                                  ->whereIn('ambito', [1, 2])
                                  ->orderBy('orden', 'asc')->get();

         return view('admin.configuracion.usuarios.modulos')->with(compact('usuario','modulos'));
    }


    /**
     * Guarda en la base de datos los módulos y las opciones seleccionadas para un usuario enlace.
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
            return redirect()->route('mostrarmodulosenlace',['id'=>$id])->withErrors($validator)->withInput();
        }
        //Fin - validación de los datos del request (formulario de registro)

        $usuario=User::find($id);
        $usuario->modulos()->sync($request->checkModulos ?? []);
        $usuario->opciones()->sync($request->checkOpciones ?? []);

        \Session::flash('success','¡Su selección ha sido registrada!');
        return redirect()->route('listadousersenlaces');
    }


    private function obtenerToken()
    {
        //Obtenemos los datos de acceso a la API
        $datosApi = AccesoApi::where('estatus', '1')->first();

        //Obtenemos la instancia para crear la petición al sistema externo de APIs
        $client = new Client();

        try {
            //Definimos los parámetros obligatorios para la petición y obtener el token
            $credenciales = [
                'grant_type'    => $datosApi->grant_type,
                'client_id'     => $datosApi->client_id,
                'client_secret' => $datosApi->client_secret,
                'username'      => $datosApi->usuario,
                'password'      => $datosApi->password,
            ];

            //Condición: Si el scope no está vacío, lo agregamos al arreglo
            if (!empty($datosApi->scope)) {
                $credenciales['scope'] = $datosApi->scope;
            }

            //Enviamos la petición usando la variable ya procesada
            $peticionApi=$client->post($datosApi->url_token, ['form_params' => $credenciales]);

            //Obtiene la respuesta de la API y con getBody se crea un streaming o flujo de datos y con getContents vaciamos
            // el flujo de datos de principio a fin, creamos el JSON que devuelve la API.
            $respuestaApi=$peticionApi->getBody()->getContents();

            //Decodificamos el JSON que devuelve la API a un arreglo asociativo de PHP para leerlo mas facilemente
            $resultadoApi=json_decode($respuestaApi, true);

            //Asignamos el valor del token que devolvio la API o NULL si la API no devolvio algún token
            $token = $resultadoApi['access_token'] ?? null;

           //Si el token no es NULL
            if ($token ) {
               return $token;
             } else if (!$token){
                $mensajeError='¡ERROR 400: No se encontró el token en la respuesta de la API!';
             }

         } catch (RequestException $e) {
             //Guardamos en el LOG
             Log::error('Error al obtener el TOKEN', [
                             'exception' => $e
                            ]);

             // Captura errores 4xx (Client Error) o 5xx (Server Error)
             if ($e->hasResponse()) {

                 //Obtenemos el código de estado de la teición (ej. 401, 404, 500)
                 $codigoError = $e->getResponse()->getStatusCode();

                 //Obtenemos los problemas o errores que tuvo la API por los cuales no logro realizar la petición
                 $errorBody = json_decode($e->getResponse()->getBody()->getContents(), true);

                 //Armamos el arrgle asociativo con la estructura que devuelve la API
                 $erroresAPI = [
                     'codigo_http' => $codigoError,
                     'origen'      => 'Error en el sistema externo de APIs.',
                     'mensaje_api' => $errorBody['message'] ?? $errorBody['error'] ?? 'No especificado',
                     'datos_raw'   => $errorBody
                 ];

                 //Construimos el mensaje de error con los datos del arreglo
                 $mensajeError = app()->environment('production')
                 ? 'Ocurrió un error inesperado al obtener el TOKEN. Por favor, inténtelo de nuevo.'
                 : 'ERROR '.$erroresAPI['codigo_http'].': '.$erroresAPI['origen'].' Detalle: '.$erroresAPI['mensaje_api'];

                 //$mensajeError='ERROR '.$erroresAPI['codigo_http'].': '.$erroresAPI['origen'].' Detalle: '.$erroresAPI['mensaje_api'];

             } else {
                 // Caso C: No hubo respuesta (servidor caído, sin internet, timeout)
                 $mensajeError = 'ERROR 500: No se pudo establecer conexión con el servidor de la API.';
             }
         }

         //Si hay algun mensaje de error cancelamos la operación y regramos a la vista del listado de usuarios enlaces
         if ($mensajeError){
             \Session::flash('error',$mensajeError);
             return redirect()->route('listadousersenlaces');
         }
    }

}