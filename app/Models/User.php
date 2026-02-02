<?php

namespace App\Models;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/*
 * Modelo de Usuario.
 * Esta clase representa la tabla 'users' en la base de datos.
 * Gestiona toda la lógica relacionada con los usuarios del sistema.
 */
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Lista de atributos que se pueden asignar masivamente.
     * Es una medida de seguridad para evitar que usuarios maliciosos modifiquen campos protegidos.
     * @var list<string>
     */
    protected $fillable = [
        'name',     // Nombre completo del usuario
        'email',    // Dirección de correo electrónico (única)
        'password', // Contraseña (almacenada encriptada)
        'rol',      // Rol del usuario: 'user', 'advanced', 'admin'
    ];

    /**
     * Atributos que NUNCA deben incluirse cuando el objeto se convierte a JSON o Array.
     * Esto protege información sensible.
     * var list<string>
     */
    protected $hidden = [
        'password',       // Ocultamos el hash de la contraseña
        'remember_token', // Ocultamos el token de "recordar sesión"
    ];

    /**
     * Conversión automática de tipos de datos.
     * Laravel transformará estos valores al leerlos de la base de datos.
     * return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Convierte 'email_verified_at' a una instancia de fecha (DateTime)
            'email_verified_at' => 'datetime',
            // Asegura que la contraseña se trate como un valor encriptado (hashed)
            'password' => 'hashed',
        ];
    }

    function peinados(): HasMany {
        return $this->hasMany('App\Models\Peinado', 'iduser');
    }
}
