<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
 * Modelo Comentario.
 * Representa la tabla 'comentario' en la base de datos.
 * Almacena las opiniones de los usuarios sobre los viajes.
 * IMPORTANTE: Solo se permite comentar si existe una reserva previa (lógica de negocio).
 */
class Comentario extends Model
{
    // Nombre de la tabla explícito.
    protected $table = 'comentario';
    
    // Lista banca de campos asignables masivamente.
    protected $fillable = [
        'idvacacion', // ID del paquete sobre el que se comenta
        'iduser',     // ID del usuario que escribe
        'texto'       // Contenido del comentario
    ];

    /*
     * Relación: Pertenencia (BelongsTo)
     * Un comentario pertenece a un Paquete específico.
     * Clave foránea: 'idvacacion'.
     */
    function paquete(): BelongsTo {
        return $this->belongsTo('App\Models\Paquete', 'idvacacion');
    }

    /*
     * Relación: Pertenencia (BelongsTo)
     * Un comentario pertenece a (es escrito por) un Usuario.
     * Clave foránea: 'iduser'.
     */
    function user(): BelongsTo {
        return $this->belongsTo('App\Models\User', 'iduser');
    }
}