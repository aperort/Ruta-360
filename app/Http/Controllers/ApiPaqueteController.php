<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Traits\JsonTrait;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/*
 * Controlador API para Paquetes.
 * Permite acceder a los datos de los paquetes de forma externa mediante JSON.
 * Útil si quisiéramos crear una App móvil en el futuro.
 */
class ApiPaqueteController extends Controller
{
    // Usamos un Trait para estandarizar las respuestas JSON (éxito, error, etc).
    use JsonTrait;

    /*
     * API: Listado de todos los paquetes.
     * GET /api/paquete
     * return: JsonResponse (Array de objetos Paquete en formato JSON)
     */
    function index(): JsonResponse {
        $paquetes = Paquete::all();
        return $this->jsonResponse($paquetes, 'Lista de paquetes');
    }

    /*
     * API: Crear nuevo paquete (Método de prueba/Dummy).
     * POST /api/paquete
     * Recibe datos JSON y crea un paquete.
     * Como es una API, asignamos un usuario por defecto (ID 1) ya que no hay sesión navegador.
     * return: JsonResponse
     */
    function store(Request $request) {
        $paquete = new Paquete($request->all());
        $paquete->iduser = 1; // Asigna al usuario Admin (ID 1) por defecto
        try {
            $paquete->save();
            $result = true;
        } catch(\Exception $e) {
            $paquete = null;
            $result = false;
        }
        return $this->jsonResponse($paquete, 'Crear paquete', $result);
    }

    /*
     * API: Detalle de un paquete.
     * GET /api/paquete/{id}
     * return: JsonResponse (objeto paquete o null si no existe)
     */
    function show(string $id): JsonResponse {
        $paquete = Paquete::find($id);
        if($paquete == null) {
            return $this->jsonResponse(null, 'Paquete no encontrado', false);
        }
        return $this->jsonResponse($paquete, 'Detalle de paquete');
    }

    // Métodos placeholder para futura implementación de Update y Destroy en API
    function update(Request $request, string $id) {
    }

    function destroy(string $id) {
    }

    /*
     * EJEMPLO: Consumo de API Externa con Guzzle.
     * Este método es una demostración de cómo nuestro servidor podría pedir datos a OTRO servidor.
     * Itera sobre IDs y hace peticiones GET.
     * Muestra el resultado crudo con dd() (Dump and Die).
     */
    function guzzle($id = 0) {
        // Configuramos el cliente HTTP (Guzzle) con la URL base
        $client = new Client([
            'base_uri' => 'https://dwes.hopto.org/',
            'timeout'  => 5.0,
        ]);
        
        $resultado = [];
        
        // Ejemplo de bucle para obtener varios elementos secuencialmente
        while($id > 0) {
            // URL relativa del recurso externo
            $url = "laraveles/barberApp/public/api/peinado/$id";
            // Hacemos la petición GET
            $response = $client->get($url);
            // Decodificamos el JSON recibido
            $data = json_decode($response->getBody(), true);
            $resultado[] = $data;
            $id = $id - 1;
        }
        // Mostramos el resultado en pantalla y paramos ejecución
        dd($resultado);
    }
}
