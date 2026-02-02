<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Crea la tabla 'reserva'.
     * Tabla intermedia (Pivot) para relacionar Usuarios y Paquetes (Reserva de viaje).
     */
    public function up(): void {
        Schema::create('reserva', function (Blueprint $table) {
            $table->id();
            
            // Relación: Usuario que reserva. Si se borra usuario, adiós reserva.
            $table->foreignId('iduser')->constrained('users')->onDelete('cascade');
            
            // Relación: Paquete reservado. Si se borra paquete, adiós reserva.
            $table->foreignId('idvacacion')->constrained('paquete')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Elimina la tabla 'reserva'.
     */
    public function down(): void {
        Schema::dropIfExists('reserva');
    }
};
