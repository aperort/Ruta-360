<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
 * Modelo Foto.
 * Representa la tabla 'foto'.
 * Almacena rutas de imágenes adicionales para la galería de un paquete.
 * Cada paquete puede tener múltiples fotos asociadas.
 */
class Foto extends Model
{
    // Nombre de la tabla.
    protected $table = 'foto';

    // Campos asignables.
    protected $fillable = [
        'idvacacion', // ID del paquete al que pertenece la foto
        'ruta'        // Ruta relativa del archivo en el sistema de almacenamiento
    ];

    /*
     * Relación: Pertenencia (BelongsTo)
     * Cada foto pertenece a un único Paquete.
     * Clave foránea: 'idvacacion'.
     */
    function paquete(): BelongsTo {
        return $this->belongsTo('App\Models\Paquete', 'idvacacion');
    }
}
