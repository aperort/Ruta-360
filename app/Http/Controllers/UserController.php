<?php

namespace App\Http\Controllers;

use App\Http\Middleware\AdminMiddleware;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;

/*
 * Controlador de Usuarios.
 * Gestión de usuarios por parte de los administradores.
 * Permite listar, crear, editar y eliminar usuarios.
 * Gestiona la asignación de roles (admin, advanced, user).
 */
class UserController extends Controller
{

    /*
     * Constructor.
     * Aplica el Middleware 'AdminMiddleware'.
     * Esto asegura que SOLO los administradores pueden acceder a CUALQUIER método de este controlador.
     */
    function __construct() {
        $this->middleware(AdminMiddleware::class);
    }

    /*
     * Listado de usuarios.
     * return: View (user.index) con todos los usuarios.
     */
    public function index(): View
    {
        return view('user.index', ['users' => User::all()]);
    }

    /*
     * Muestra formulario para crear usuario.
     * Envía la lista de roles disponibles ('user', 'advanced', 'admin') a la vista.
     * return: View (user.create)
     */
    public function create(): View
    {
        $rols = ['user', 'advanced', 'admin'];
        return view('user.create', ['rols' => $rols]);
    }

    /*
     * Almacena un nuevo usuario.
     * Valida email único y rol correcto.
     * La contraseña se encripta automáticamente en el Modelo User (casts).
     * return: RedirectResponse
     */
    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'password'  => 'required|string|min:4', 
            'rol'       => 'required|in:user,admin,advanced', // Solo roles permitidos
        ]);

        $user = new User($validated);
        $user->save();
        return redirect()->route('user.index')->with('mensajeTexto', 'Usuario creado correctamente.');
    }

    /*
     * Muestra detalle de un usuario.
     * return: View (user.show)
     */
    public function show(User $user): View
    {
        return view('user.show', ['user' => $user]);
    }

    /*
     * Muestra formulario para editar usuario existente.
     * Permite al admin cambiar nombre, email, password y ROL.
     * return: View (user.edit)
     */
    public function edit(User $user): View
    {
        $rols = ['user', 'advanced', 'admin'];
        return view('user.edit', [
            'user' => $user,
            'rols' => $rols
        ]);
    }

    /*
     * Actualiza un usuario.
     * Maneja validación de email único ignorando al propio usuario.
     * Actualiza password solo si se ha rellenado el campo. Si no se rellena, se mantiene 
     * la contraseña anterior.
     * return: RedirectResponse
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $rules = [
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users,email,' . $user->id, // Ignora su propio ID
            'rol'       => 'required|in:user,admin,advanced',
        ];

        // Solo validamos password si el campo no está vacío
        if($request->filled('password')) {
            $rules['password'] = 'string|min:4';
        }

        $validated = $request->validate($rules);

        $user->fill($validated);

        // Arreglo para actualizar estado de verificación desde el admin
        if($request->has('verified')) {
            // Si marcan el checkbox y no estaba verificado, lo verificamos
            if($user->email_verified_at == null) {
                $user->email_verified_at = now();
            }
        } else {
            // Si desmarcan el checkbox, quitamos la verificación
            $user->email_verified_at = null;
        }

        $user->save();
        return redirect()->route('user.index')->with('mensajeTexto', 'Usuario actualizado correctamente.');
    }

    /*
     * Elimina un usuario.
     * return: RedirectResponse
     */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();
        return redirect()->route('user.index');
    }
}
