<?php

namespace App\Http\Controllers;

use App\Models\Paquete; // Usamos Paquete, no Peinado (corrección de nombre)
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/*
 * Controlador de Imágenes.
 * Se encarga de servir las imágenes almacenadas en carpetas privadas o protegidas.
 * Esto permite controlar quién ve qué imagen si hiciera falta.
 */
class ImagenController extends Controller {
    
    /*
     * Sirve una imagen desde el almacenamiento privado.
     * INPUT: $id del paquete.
     * LÓGICA:
     * 1. Busca el paquete por ID.
     * 2. Comprueba si tiene imagen asignada y si el archivo físico existe.
     * 3. Si falla algo, devuelve una imagen "por defecto" (noimage.jpg) desde public.
     * 4. Si todo ok, devuelve el archivo real.
     * return: BinaryFileResponse (el archivo de imagen en sí)
     */
    function imagen($id): BinaryFileResponse {
        // Buscamos el paquete en la BD
        $paquete = Paquete::find($id);

        // Verificamos condiciones de error:
        // - Paquete no existe
        // - Campo imagen_principal es nulo
        // - El archivo físico no está donde debería
        if($paquete == null ||
                $paquete->imagen_principal == null ||
                !file_exists(storage_path('app/public') . '/' . $paquete->imagen_principal)) {
            // Devolvemos imagen de fallback
            return response()->file(base_path('public/assets/img/noimage.jpg'));
        }
        
        // Devolvemos la imagen real
        return response()->file(storage_path('app/public') . '/' . $paquete->imagen_principal);
    }
}