<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Crea la tabla 'paquete'.
     * Esta es la tabla principal que contiene la información de los viajes disponibles.
     */
    public function up(): void {
        Schema::create('paquete', function (Blueprint $table) {
            $table->id(); // ID único del paquete
            $table->string('titulo', 100)->unique(); // Título del viaje, único para evitar confusión
            $table->text('descripcion'); // Descripción detallada
            $table->decimal('precio', 8, 2); // Precio con 2 decimales (hasta 999999.99)
            
            // Claves foráneas (Foreign Keys)
            $table->foreignId('idtipo'); // Relación con la tabla 'tipo'
            $table->string('pais', 60); // País destino
            $table->string('imagen_principal', 100)->nullable(); // Ruta imagen portada (puede ser nula)
            $table->foreignId('iduser'); // Relación con usuario creador
            
            $table->timestamps(); // Fechas creación/edición
            
            // Definición explícita de las restricciones de clave foránea
            $table->foreign('idtipo')->references('id')->on('tipo');
            $table->foreign('iduser')->references('id')->on('users');
        });
    }

    /**
     * Elimina la tabla 'paquete'.
     */
    public function down(): void {
        Schema::dropIfExists('paquete');
    }
};