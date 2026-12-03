<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class VerificaAccesoAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $tipoUsuario=\Auth::user()->tipo;
        $estatusUsuario=\Auth::user()->estatus;

        if($tipoUsuario==1 && $estatusUsuario>0)
        {//Inicio If si el usuario es Administrador
            return $next($request);
        }//Fin If si el usuario es Administrador
        else
        {//Fin ELSE si el usuario NO ES Administrador
           \Session::flash('errorM','¡Acceso autorizado solo para administradores!');
           return redirect()->route('panel-informativo');
        }//Fin ELSE si el usuario NO ES Administrador

    }
}
