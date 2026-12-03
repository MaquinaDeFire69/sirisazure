<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class VerificaAccesoEnlace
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

        if($tipoUsuario==2 && $estatusUsuario>0)
        {//Inicio If si el usuario es Enlace
            return $next($request);
        }//Fin If si el usuario es Enlace
        else
        {//Fin ELSE si el usuario NO ES Enlace
            \Session::flash('errorM','¡Acceso autorizado solo para enlaces de entes públicos!');
             return redirect()->route('enlace.panel-informativo');
        }//Fin ELSE si el usuario NO ES Enlace

    }
}
