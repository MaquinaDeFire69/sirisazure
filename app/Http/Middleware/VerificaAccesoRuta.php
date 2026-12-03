<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class VerificaAccesoRuta
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $permiso,$recurso): Response
    {

        $usuario = Auth::user();

        if (!$usuario->verificarPermiso($permiso,$recurso)) {

            $tipoUsuario=\Auth::user()->tipo;

            if ($tipoUsuario===1)
            {
                \Session::flash('errorM','¡No tiene permitido el acceso!');
                return redirect()->route('panel-informativo');
            }
            elseif ($tipoUsuario===2)
            {
                \Session::flash('errorM','¡No tiene permitido el acceso!');
                return redirect()->route('enlace.panel-informativo');
            }

        }

        return $next($request);

    }
}
