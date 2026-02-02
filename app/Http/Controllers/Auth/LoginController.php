<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

/*
 * Controlador de Inicio de Sesión (Login).
 * Gestiona la autenticación de usuarios y la redirección tras entrar.
 * Utiliza el Trait 'AuthenticatesUsers' de Laravel que contiene toda la lógica compleja.
 */
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    | Hereda la funcionalidad del Trait AuthenticatesUsers.
    | Solo necesitamos configurar a dónde redirigir y el middleware.
    */

    use AuthenticatesUsers;

    /**
     * Ruta de redirección tras un login exitoso.
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Constructor.
     * Configura el middleware.
     * - 'guest': Solo accesible para NO logueados (excepto el método logout).
     * - 'auth': El método logout requiere estar logueado para poder salir.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
