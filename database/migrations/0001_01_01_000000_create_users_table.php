<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Método principal que crea las tablas en la base de datos.
     */
    public function up(): void
    {
        /*
         * Tabla 'users': Almacena los usuarios del sistema.
         */
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // ID autoincremental
            $table->string('name'); // Nombre completo
            $table->string('email')->unique(); // Correo único
            $table->timestamp('email_verified_at')->nullable(); // Fecha verificación email
            $table->string('password'); // Contraseña encriptada
            $table->rememberToken(); // Token para "recordar sesión"
            
            // Campo ROL: Enum define los valores permitidos. Default: 'user'.
            $table->enum('rol', ['admin', 'advanced', 'user'])->default('user');
            
            $table->timestamps(); // created_at y updated_at
        });

        /*
         * Seeding Inicial: Creamos el usuario Administrador base.
         * Esto asegura que al desplegar la app ya exista un admin para entrar.
         */
        $user = new App\Models\User();
        $user->name = 'admin';
        $user->email = 'admin@admin.es';
        $user->password = Illuminate\Support\Facades\Hash::make('scotttiger'); // Clave encriptada
        $user->rol = 'admin'; // Rol privilegiado
        $user->email_verified_at = Carbon\Carbon::now(); // Email ya verificado
        $user->save();

        /*
         * Tabla para gestionar reseteo de contraseñas.
         */
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        /*
         * Tabla para gestionar sesiones de usuario (drivers database).
         */
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     * Método para deshacer los cambios (borrar tablas).
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
