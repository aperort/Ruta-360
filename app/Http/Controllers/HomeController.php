<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

/*
 * Controlador Home.
 * Gestiona el panel de control del usuario (Dashboard) y la gestión de su propio perfil.
 */
class HomeController extends Controller {
    
    /*
     * Constructor.
     * Define reglas de acceso por middleware.
     * - Para ver el home ('index'): Basta con estar logueado ('auth').
     * - Para editar el perfil ('edit', 'update'): Debes estar logueado Y haber verificado tu email ('verified').
     */
    function __construct() {
        $this->middleware('auth')->only(['index']);
        $this->middleware('verified')->only(['edit', 'update']);
    }

    /*
     * Muestra el formulario para editar el perfil del usuario.
     * return: View (auth.edit)
     */
    function edit(): View {
        return view('auth.edit');
    }

    /*
     * Página principal del área privada del usuario (Dashboard).
     * return: View (auth.home)
     */
    function index(): View {
        return view('auth.home');
    }

    /*
     * Actualiza el perfil del usuario (Nombre, Email, Password).
     * Lógica compleja de validación y seguridad.
     * return: RedirectResponse
     */
    function update(Request $request): RedirectResponse {
        // Obtenemos el usuario autenticado actualmente
        $user = Auth::user();
        
        // Reglas de validación
        $rules = [
            'name'            => 'required|max:255',
            'email'           => 'required|max:255|email',
            'currentpassword' => 'nullable|current_password', // Valida que coincida con la real
            'password'        => 'nullable|min:8|confirmed'   // Valida que password coincida con password_confirmation
        ];
        
        // Mensajes personalizados de error en español
        $messages = [
            'name.required'                     => 'El nombre es obligatorio',
            'name.max'                          => 'Nombre demasiado largo',
            'email.required'                    => 'El email es obligatorio',
            'email.email'                       => 'Formato de email inválido',
            'currentpassword.current_password'  => 'La contraseña actual no es correcta',
            'password.min'                      => 'La nueva contraseña debe tener al menos 8 caracteres',
            'password.confirmed'                => 'Las contraseñas no coinciden',
        ];
        
        // Ejecutar validación
        $validator = Validator::make($request->all(), $rules, $messages);
        if($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }
        
        // Asignar nuevos valores
        $user->name = $request->name;
        
        // Si el usuario cambia su email, invalidamos la verificación
        // para obligarle a verificar el nuevo correo.
        if($request->email != $user->email) {
            $user->email = $request->email;
            $user->email_verified_at = null;
        }
        
        // Si ha introducido contraseñas para cambiarlas
        if($request->password != null && $request->currentpassword != null) {
            $user->password = Hash::make($request->password);
            // Auth::logout(); // Opcional: Cerrar sesión al cambiar clave
        }
        
        // Intentar guardar cambios
        try {
            $result = $user->save();
            $message = 'Perfil actualizado correctamente';
        } catch(\Exception $e) {
            $message = 'Error al actualizar el perfil';
            $result = false;
        }
        
        $messageArray = ['general' => $message];
        
        if($result) {
            return redirect()->route('home')->with($messageArray);
        } else {
            return back()->withInput()->withErrors($messageArray);
        }
    }
}