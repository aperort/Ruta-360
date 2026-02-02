<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/*
 * Controlador Base.
 * Todos los controladores de la aplicación heredan de esta clase.
 * Proporciona funcionalidades comunes como validación y autorización.
 */
class Controller extends BaseController {

    // Traits: Añaden funcionalidad extra a la clase.
    // - AuthorizesRequests: Permite usar $this->authorize()
    // - ValidatesRequests: Permite usar $this->validate()
    use AuthorizesRequests, ValidatesRequests;

}