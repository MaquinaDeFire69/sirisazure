<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        //Verifico los datos del request para validarlos (Email y Password)
        $request->authenticate();

        //Generamos un nuevo ID de sesión
        $request->session()->regenerate();

        //Obtengo los datos del usuario autenticado
        $usuario = $request->user();

        //Determinar la ruta de inicio (dashboard) según el tipo de usuario
        $panelRuta=$usuario->tipo === 1 ? route('panel-informativo', absolute: false) : route('enlace.panel-informativo', absolute: false);

        //Redirigimos a la URL del Panel Informativo Correspondiente
        return redirect()->intended($panelRuta);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
