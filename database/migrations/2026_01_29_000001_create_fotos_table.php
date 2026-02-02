<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    /**
     * Crea la tabla 'foto'.
     * Permite tener múltiples imágenes adicionales para un mismo paquete (Galería).
     */
    public function up(): void {
        Schema::create('foto', function (Blueprint $table) {
            $table->id();
            
            // Relación con Paquete. 
            // constrained: infiere la tabla 'paquete' o usa la convención. 
            // onDelete('cascade'): Si borro el paquete, se borran sus fotos automáticamente.
            $table->foreignId('idvacacion')->constrained('paquete')->onDelete('cascade');
            
            $table->string('ruta'); // Ruta donde se guarda el archivo
            $table->timestamps();
        });
    }

    /**
     * Elimina la tabla 'foto'.
     */
    public function down(): void {
        Schema::dropIfExists('foto');
    }
};
