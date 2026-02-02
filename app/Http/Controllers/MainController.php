<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Tipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MainController extends Controller {

    /*
     * Muestra la página estática "Sobre Nosotros".
     * Simplemente devuelve la vista correspondiente sin lógica adicional.
     * return: View (main.about)
     */
    function about(): View {
        return view('main.about');
    }

    /*
     * Método auxiliar: Define el campo por el que ordenaremos los resultados SQL.
     * input: string|null $str (valor que viene de la URL, ej: ?field=2)
     * lógica:
     * - Mapea un número (1, 2, 3) a un nombre real de columna en la BD.
     * - Esto es importante por SEGURIDAD: Evita inyección SQL directa en 'orderBy'.
     * return: string (nombre del campo validado)
     */
    function getField(?string $str): string {
        $values = [
            1 => 'paquete.id',     // Ordenar por ID (defecto)
            2 => 'paquete.precio', // Ordenar por Precio
            3 => 'tipo.nombre'     // Ordenar por Tipo de viaje (nombre en tabla relacionada)
        ];
        return $this->getParam($str, $values);
    }

    /*
     * Método auxiliar: Define la dirección de la ordenación (ASC o DESC).
     * input: string|null $str (valor de URL)
     * return: string ('asc' o 'desc')
     */
    function getOrder(string|null $str): string {
        $values = [
            1 => 'asc',  // Ascendente (A-Z, 0-9)
            2 => 'desc'  // Descendente (Z-A, 9-0)
        ];
        return $this->getParam($str, $values);
    }

    /*
     * Helper genérico para validar parámetros contra una lista blanca.
     * Si el valor recibido ($str) existe en la lista permitida ($values), lo devuelve.
     * Si no, devuelve el valor por defecto (el índice 1).
     */
    function getParam(?string $str, array $values): string {
        $result = $values[1]; // Valor por defecto
        if(isset($values[$str])) {
            $result = $values[$str];
        }
        return $result;
    }

    /*
     * Método Principal (main).
     * Muestra la portada con el listado de paquetes.
     * Gestiona:
     * 1. Búsqueda por texto (parámetro 'q').
     * 2. Filtrado por precio (desde / hasta).
     * 3. Filtrado por tipo de viaje.
     * 4. Ordenación y Paginación.
     */
    function main(Request $request): View {
        // 1. Recuperamos y validamos los parámetros de la URL
        $field = $this->getField($request->field); // Campo de orden
        $order = $this->getOrder($request->order); // Dirección orden
        $desde = $request->desde;   // Precio mínimo
        $hasta = $request->hasta;   // Precio máximo
        $idtipo = $request->idtipo; // Filtro por categoría
        $q = $request->q;           // Buscador de texto general
        
        // 2. Iniciamos la construcción de la consulta SQL ("Query Builder")
        $query = Paquete::query(); 
        
        // 3. Unimos con la tabla 'tipo' para poder buscar/ordenar por nombre del tipo
        // "join tipo on paquete.idtipo = tipo.id"
        $query->join('tipo', 'paquete.idtipo', '=', 'tipo.id'); 
        
        // 4. Seleccionamos qué columnas queremos traer.
        // Importante: traemos todo de paquete y el nombre del tipo.
        $query->select('paquete.*', 'tipo.nombre'); 

        // 5. Aplicamos filtros condicionales
        if($idtipo != null) {
            $query->where('idtipo', '=', $idtipo); // WHERE idtipo = X
        }
        if($desde != null) {
            $query->where('precio', '>=', $desde); // WHERE precio >= X
        }
        if($hasta != null) {
            $query->where('precio', '<=', $hasta); // WHERE precio <= Y
        }
        
        // 6. Buscador General (Caja de texto)
        // Busca la cadena '$q' en múltiples columnas usando OR
        if($q != null) {
            $query->where(function($subquery) use ($q) {
                $subquery
                    ->where('paquete.id', 'like', "%$q%")
                    ->orWhere('paquete.pais', 'like', '%' . $q . '%')       // Busca en País
                    ->orWhere('paquete.titulo', 'like', '%' . $q . '%')     // Busca en Título
                    ->orWhere('paquete.descripcion', 'like', '%' . $q . '%')// Busca en Descripción
                    ->orWhere('paquete.precio', 'like', '%' . $q . '%')     // Busca en Precio
                    ->orWhere('tipo.nombre', 'like', '%' . $q . '%');       // Busca en Nombre del Tipo
            });
        }

        // 7. Aplicamos ordenación final
        $query->orderBy($field, $order);
        
        // 8. Ejecutamos paginación (6 items por página)
        // withQueryString() mantiene los filtros en la URL al cambiar de página.
        $paquetes = $query->paginate(6)->withQueryString();
       
        // 9. Obtenemos lista de tipos para el desplegable del filtro
        $tipos = Tipo::pluck('nombre', 'id'); 

        // 10. Devolvemos la vista con todos los datos necesarios
        return view('main.main', [
            'desde'         => $desde,
            'hasPagination' => true,
            'hasta'         => $hasta,
            'idtipo'        => $idtipo,
            'paquetes'      => $paquetes,
            'tipos'         => $tipos,
            'q'             => $q,
        ]);
    }

    /*
     * Muestra una página spa (Single Page Application) o de contacto.
     * De momento es solo una vista simple.
     */
    function spa() {
        return view('main.spa');
    }
}