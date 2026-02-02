<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Crea la tabla 'comentario'.
     * Almacena las opiniones de los usuarios sobre los paquetes.
     */
    public function up(): void {
        Schema::create('comentario', function (Blueprint $table) {
            $table->id();
            
            // IDs para claves foráneas
            $table->foreignId('iduser'); // Usuario que comenta
            $table->foreignId('idvacacion'); // Paquete comentado
            
            $table->text('texto'); // El comentario en sí
            $table->timestamps();
            
            // Relaciones
            $table->foreign('iduser')->references('id')->on('users');
            $table->foreign('idvacacion')->references('id')->on('paquete');
        });
    }

    /**
     * Elimina la tabla 'comentario'.
     */
    public function down(): void {
        Schema::dropIfExists('comentario');
    }
};
