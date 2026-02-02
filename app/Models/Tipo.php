<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/*
 * Modelo Tipo.
 * Representa la tabla 'tipo'.
 * Define las categorías de los viajes (ej. Playa, Montaña, Relax, Aventura).
 * Se usa para agrupar y filtrar paquetes.
 */
class Tipo extends Model {
    
    // Nombre de la tabla.
    protected $table = 'tipo';

    // Desactivamos los 'timestamps' (created_at, updated_at).
    // Esta tabla es estática y no necesitamos registrar cuándo se creó/modificó cada tipo.
    public $timestamps = false;
    
    // Campos asignables.
    protected $fillable = ['nombre'];

    /*
     * Relación: Uno a Muchos (HasMany)
     * Un Tipo puede tener asociados muchos Paquetes.
     * Ejemplo: El tipo "Playa" puede tener 50 paquetes asociados.
     */
    function paquetes(): HasMany {
        return $this->hasMany('App\Models\Paquete', 'idtipo');
    }
}