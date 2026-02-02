<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Inicializa la tabla 'tipo'.
     * Esta tabla actúa como un catálogo para clasificar los paquetes (Ej: Playa, Montaña).
     */
    public function up(): void {
        Schema::create('tipo', function (Blueprint $table) {
            $table->id(); // Identificador único
            // Nombre de la categoría. 'unique' para evitar duplicados.
            $table->string('nombre', 110)->unique(); 
        });
        
        // Seeding temporal: inserta un valor por defecto al crear la tabla.
        $tipo = new \App\Models\Tipo();
        $tipo->nombre = 'Playa';
        $tipo->save();
    }

    /**
     * Elimina la tabla 'tipo'.
     */
    public function down(): void {
        Schema::dropIfExists('tipo');
    }
};