<?php

namespace App\Http\Controllers\MiCuenta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
//use Illuminate\Validation\Rule;

class CambiarContrasenaController extends Controller
{
    public function index ()
    {
        return view ('auth.cambiarpassword');
    }


    public function cambiarPassword (Request $request)
    {
        //Inicio - validación de los datos del request (formulario de cambio de passwor)
        $validator = Validator::make($request->all(), [
           'password'=>'required|min:8|max:255|confirmed',
           'password_confirmation'=>'required|min:8|max:255',
        ],[
           'password.required'=>'La NUEVA CONTRASEÑA del usuario es un dato obligatorio.',
           'password.min'=>'La NUEVA CONTRASEÑA del usuario debe contener minimo 8 caracteres.',
           'password.max'=>'La NUEVA CONTRASEÑA del usuario debe contener máximo 255 caracteres.',
           'password_confirmation.required'=>'La CONFIRMACIÓN DE LA CONTRASEÑA del usuario es un dato obligatorio.',
           'password_confirmation.min'=>'La CONFIRMACIÓN DE LA CONTRASEÑA del usuario debe contener minimo 8 caracteres.',
           'password_confirmation.max'=>'La CONFIRMACIÓN DE LA CONTRASEÑA del usuario debe contener máximo 255 caracteres.',
           'password.confirmed'=>'La NUEVA CONTRASEÑA y la CONFIRMACIÓN DE LA CONTRASEÑA debe ser iguales.',
        ]);

        if ($validator->fails()) {
           return redirect()->route('admin.cambiarcontra')->withErrors($validator)->withInput();
        }
        //Fin - validación de los datos del request (formulario de registro)

        //ID del usuario logeado
        $user_id=\Auth::user()->id;

        //Obtengo los datos del usuario a modificar el password
        $usuario=User::find($user_id);

        //Actualizo el password del usuario con los datos que llegaron del request
        $usuario->password=Hash::make($request->password);
        $usuario->save();

        //Inicio - Redirección a la vista cambiar password
        \Session::flash('success','Los datos del usuario han sido registrados');
         return redirect()->route('admin.cambiarcontra');
    }

}
