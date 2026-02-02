<?php

namespace App\Http\Controllers;

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Necesario para Auth::user()
use Symfony\Component\HttpFoundation\Response;

/*
 * Middleware de Administrador.
 * Actúa como un filtro de seguridad antes de llegar al controlador.
 * Verifica si el usuario tiene permisos de administración.
 */
class AdminMiddleware
{
    /*
     * Método principal del Middleware.
     * Intercepta la petición (Request).
     * 
     * Lógica de Acceso:
     * 1. Usuario NO logueado -> Redirige al Login.
     * 2. Usuario logueado pero NO es admin/advanced -> Redirige al Home (Acceso Denegado).
     * 3. Usuario es Admin o Advanced -> Pasa ($next($request)).
     * 
     * @param Request $request: La petición http actual.
     * @param Closure $next: La función que llama al siguiente paso (el controlador).
     * @return Response: La respuesta final o una redirección.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user(); // Obtenemos usuario actual
        
        // Comprobación 1: Autenticación
        if($user == null) {
            return redirect()->route('login');
        } 
        // Comprobación 2: Autorización (Roles)
        // Permitimos acceso si es 'admin' O 'advanced'.
        elseif($user->rol != 'admin' && $user->rol != 'advanced') {
            return redirect()->route('home'); // Fuera de aquí
        } else {
            // Acceso Concedido: continuamos con la petición original.
            return $next($request);
        }
    }
}
