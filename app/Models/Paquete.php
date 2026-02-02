<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/*
 * Modelo Paquete.
 * Representa la tabla 'paquete' de la base de datos.
 * Contiene la información de los viajes disponibles.
 */
class Paquete extends Model {

    // Nombre de la tabla en la base de datos (opcional si sigue la convención, pero explícito aquí).
    protected $table = 'paquete';

    // Lista blanca de campos que se pueden rellenar masivamente.
    protected $fillable = [
        'titulo',           // Título del viaje
        'descripcion',      // Descripción detallada
        'precio',           // Coste por persona
        'idtipo',           // ID del tipo de viaje (clave foránea)
        'pais',             // País de destino
        'imagen_principal', // Ruta del archivo de imagen de portada
        'iduser'            // ID del usuario que creó el paquete (admin)
    ];

    /*
     * Método auxiliar para obtener la URL completa de la imagen.
     * Lógica:
     * 1. Verifica si hay una imagen principal asignada.
     * 2. Comprueba si el archivo existe realmente en el disco 'public'.
     * 3. Si existe, devuelve la URL correcta.
     * 4. Si no, devuelve una imagen por defecto (placeholder).
     * return: string (URL de la imagen)
     */
    function getPath(): string {
        $path = url('assets/img/noimage.jpg'); // Imagen por defecto
        if($this->imagen_principal != null &&
                file_exists(storage_path('app/public') . '/' . $this->imagen_principal)) {
            $path = url('storage/' . $this->imagen_principal);
        }
        return $path;
    }

    /*
     * Relación: Pertenencia (BelongsTo)
     * Un Paquete pertenece a un Tipo de viaje.
     * Clave foránea: 'idtipo'.
     */
    function tipo(): BelongsTo {
        return $this->belongsTo('App\Models\Tipo', 'idtipo');
    }

    /*
     * Relación: Uno a Muchos (HasMany)
     * Un Paquete puede tener muchos Comentarios.
     * Clave foránea en tabla comentarios: 'idvacacion'.
     */
    function comentarios(): HasMany {
        return $this->hasMany('App\Models\Comentario', 'idvacacion');
    }

    /*
     * Relación: Uno a Muchos (HasMany)
     * Un Paquete puede tener muchas Fotos en su galería.
     * Clave foránea en tabla fotos: 'idvacacion'.
     */
    function fotos(): HasMany {
        return $this->hasMany('App\Models\Foto', 'idvacacion');
    }

    /*
     * Relación: Uno a Muchos (HasMany)
     * Un Paquete puede tener muchas Reservas asociadas.
     * Clave foránea en tabla reservas: 'idvacacion'.
     */
    function reservas(): HasMany {
        return $this->hasMany('App\Models\Reserva', 'idvacacion');
    }

    /*
     * Relación: Pertenencia (BelongsTo)
     * Un Paquete pertenece (fue creado por) un Usuario.
     * Clave foránea: 'iduser'.
     */
    function user(): BelongsTo {
        return $this->belongsTo('App\Models\User', 'iduser');
    }
}