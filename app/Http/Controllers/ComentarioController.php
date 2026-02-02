<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/*
 * Controlador de Comentarios.
 * Gestiona la creación, edición y visualización de opiniones.
 * Lógica clave: Solo usuarios que han reservado pueden comentar.
 */
class ComentarioController extends Controller {

    /*
     * Muestra el formulario para crear un comentario.
     * (A menudo no se usa si el form está incrustado en la vista 'show' del paquete).
     * return: View (comentario.create)
     */
    function create(): View {
        return view('comentario.create');
    }

    /*
     * Elimina un comentario.
     * Actualmente solo recarga la página (stub).
     * Debería incluir lógica de $comentario->delete().
     * return: RedirectResponse
     */
    function destroy(Comentario $comentario): RedirectResponse {
        // Validación de seguridad:
        // Solo permitimos borrar si el usuario logueado es el autor del comentario.
        if($comentario->iduser == Auth::id()) {
            try {
                $comentario->delete(); // Borramos el registro
                // Redirigimos atrás con mensaje de éxito
                return back()->with('mensajeTexto', 'Comentario eliminado.');
            } catch (\Exception $e) {
                return back()->withErrors(['mensajeTexto' => 'Error al eliminar.']);
            }
        } else {
            // Si intenta borrar un comentario ajeno, le denegamos acceso (403).
            abort(403);
        }
    }

    /*
     * Muestra el formulario de edición.
     * Seguridad: Solo el autor del comentario puede editarlo.
     * return: View si es autor, Error 403 si no.
     */
    function edit(Request $request, Comentario $comentario): View {
        if($comentario->iduser == Auth::id()) {
            return view('comentario.edit', ['comentario' => $comentario]);
        } else {
            abort(403); // Prohibido
        }
    }

    /*
     * Listado de comentarios.
     * return: View (comentario.index)
     */
    function index(): View {
        return view('comentario.index');
    }

    /*
     * Muestra un comentario individual.
     * return: View (comentario.show)
     */
    function show(Comentario $comentario): View {
        return view('comentario.show', ['comentario' => $comentario]);
    }

    /*
     * Guarda un nuevo comentario.
     * VALIDACIÓN CRÍTICA:
     * - Comprueba que el usuario realmente haya reservado el paquete antes de permitirle comentar.
     * - Si no tiene reserva, rechaza la acción con error.
     * return: RedirectResponse (back)
     */
    function store(Request $request): RedirectResponse {
        $result = false;
        $txtMessage = 'No se ha podido agregar el comentario.';
        
        $idvacacion = $request->input('idvacacion');
        
        // Lógica de negocio: Verificar Reserva Previa
        // Buscamos en la tabla reservas si existe el par actual (usuario, paquete)
        $reserva = \App\Models\Reserva::where('iduser', Auth::id())
                        ->where('idvacacion', $idvacacion)
                        ->exists();

        // Si no existe reserva, bloqueamos el comentario.
        if (!$reserva) {
             return back()->withInput()->withErrors(['mensajeTexto' => 'Debes reservar el paquete para poder comentar.']);
        }
        
        // Creamos el comentario
        $comentario = new Comentario($request->all());
        $comentario->iduser = Auth::id(); // Asignamos autor
        try {
            $result = $comentario->save();
            $txtMessage = 'Comentario agregado correctamente';
        } catch(\Exception $e) {
            $txtMessage = $e->getMessage();
        }
        
        $message = ['mensajeTexto' => $txtMessage];
        
        if($result) {
            return back()->with($message);
        } else {
            return back()->withInput()->withErrors($message);
        }
    }

    /*
     * Actualiza un comentario existente.
     * Seguridad: Verifica nuevamente que el usuario logueado sea el autor.
     * return: RedirectResponse (al paquete si éxito, atrás si error)
     */
    function update(Request $request, Comentario $comentario): RedirectResponse {
        // Verificación de autoría
        if($comentario->iduser == Auth::id()){
            $result = false;
            $comentario->fill($request->all());
            try {
                $result = $comentario->save();
                $txtmessage = 'Comentario modificado.';
            } catch(\Exception $e) {
                $txtmessage = 'Error al actualizar.';
            }
            $message = ['mensajeTexto' => $txtmessage];
            
            if($result) {
                // Redirigimos al detalle del paquete para ver el comentario actualizado
                return redirect()->route('paquete.show', $comentario->idvacacion)->with($message);
            } else {
                return back()->withInput()->withErrors($message);
            }
        } else {
            // Si intenta editar comentario de otro, lo mandamos fuera
            return redirect()->route('main');
        }
    }
}