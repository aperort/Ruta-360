<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Añadido import faltante
use Symfony\Component\HttpFoundation\Response;

/*
 * Middleware Avanzado.
 * Similar al AdminMiddleware, protege rutas para usuarios con ciertos privilegios.
 */
class AdvancedMiddleware
{
    /*
     * Maneja la petición entrante.
     * Filtra el acceso basándose en el rol del usuario.
     * Permite paso solo a 'admin' o 'advanced'.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        // 1. Si no hay usuario, al login.
        if($user == null) {
            return redirect()->route('login');
        } 
        // 2. Si es Advanced o Admin, pasa.
        elseif($user->rol == 'advanced' || $user->rol == 'admin') {
            return $next($request);
        } 
        // 3. Si no (es usuario normal), a la home.
        else {
            return redirect()->route('home');
        }
    }
}
