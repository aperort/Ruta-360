<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
 * Modelo Reserva.
 * Representa la tabla 'reserva'.
 * Actúa como una tabla pivot (intermedia) entre Usuario y Paquete.
 * Registra qué usuario ha reservado qué viaje.
 */
class Reserva extends Model
{
    // Nombre explícito de la tabla.
    protected $table = 'reserva';

    // Campos permitidos para asignación masiva.
    protected $fillable = [
        'iduser',     // ID del usuario que reserva
        'idvacacion'  // ID del paquete reservado
    ];

    /*
     * Relación: Pertenencia (BelongsTo)
     * Una reserva pertenece a un Usuario concreto.
     */
    function user(): BelongsTo {
        return $this->belongsTo('App\Models\User', 'iduser');
    }

    /*
     * Relación: Pertenencia (BelongsTo)
     * Una reserva pertenece a un Paquete concreto.
     */
    function paquete(): BelongsTo {
        return $this->belongsTo('App\Models\Paquete', 'idvacacion');
    }
}
