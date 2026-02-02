<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/*
 * Controlador de Tipos.
 * Gestiona las categorías de viajes (Playa, Montaña, etc).
 * Actualmente tiene funcionalidades básicas y stubs (placeholders) para futura expansión.
 */
class TipoController extends Controller {

    /*
     * Muestra el formulario de creación de un nuevo tipo.
     * return: View (tipo.create)
     */
    function create(): View {
        return view('tipo.create');
    }

    /*
     * Elimina un tipo.
     * - Parámetro: Objeto Tipo inyectado automáticamente.
     * - Acción actual: Redirige atrás sin borrar (Pendiente de implementar).
     * return: RedirectResponse
     */
    function destroy(Tipo $tipo): RedirectResponse {
        return back();
    }

    /*
     * Muestra formulario de edición.
     * return: View (tipo.edit) con los datos del tipo.
     */
    function edit(Tipo $tipo): View {
        return view('tipo.edit', ['tipo' => $tipo]);
    }

    /*
     * Listado principal de tipos.
     * return: View (tipo.index)
     */
    function index(): View {
        return view('tipo.index');
    }

    /*
     * Ver detalles de un tipo específico.
     * return: View (tipo.show)
     */
    function show(Tipo $tipo): View {
        return view('tipo.show', ['tipo' => $tipo]);
    }

    /*
     * Guardar un nuevo tipo en BD.
     * Acción actual: Redirige atrás (Pendiente de implementar lógica save).
     * return: RedirectResponse
     */
    function store(Request $request): RedirectResponse {
        return back();
    }

    /*
     * Actualizar un tipo existente.
     * Acción actual: Redirige atrás (Pendiente de implementar lógica save).
     * return: RedirectResponse
     */
    function update(Request $request, Tipo $tipo): RedirectResponse {
        return back();
    }
}