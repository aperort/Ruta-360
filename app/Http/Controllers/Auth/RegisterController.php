<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/*
 * Controlador de Registro.
 * Gestiona el alta de nuevos usuarios en el sistema.
 * Utiliza el Trait 'RegistersUsers' para la lógica base.
 */
class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    | Valida y crea nuevos usuarios.
    */

    use RegistersUsers;

    /**
     * Ruta de redirección tras un registro exitoso (autologin).
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Constructor.
     * Aplica middleware 'guest' para asegurar que solo visitantes (no logueados) puedan registrarse.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Validador de los datos de registro entrantes.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Crea la nueva instancia de usuario tras una validación exitosa.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            // Hash::make encripta la contraseña.
            // Aunque el Modelo User ya tenga un cast 'hashed', lo mantenemos explícito aquí por claridad.
            'password' => Hash::make($data['password']),
        ]);
    }
}
