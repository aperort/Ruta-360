<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaqueteCreateRequest; // Request personalizado para validación
use App\Models\Paquete;
use App\Models\Tipo;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

/*
 * Controlador de Paquetes.
 * Es el núcleo de la gestión de viajes.
 * Permite: CRUD completo (Crear, Leer, Actualizar, Borrar), subir fotos, y filtrar.
 */
class PaqueteController extends Controller
{
    /*
     * Constructor.
     * Define las reglas de seguridad (Middleware).
     * - 'verified': Solo usuarios con email verificado pueden acceder.
     * - .except(...): Excluimos 'show', 'index', 'tipo' para que sean públicos.
     * Por tanto, crear, editar, borrar y guardar SÍ requieren verificación (y admin, según web.php).
     */
    function __construct() {
        $this->middleware('verified')->except(['show', 'index', 'tipo']);
    }

    /*
     * Muestra el formulario para crear un nuevo paquete.
     * Recupera los tipos de viaje (Playa, Montaña...) para llenar el desplegable.
     * return: View (paquete.create)
     */
    function create(): View {
        $tipos = Tipo::pluck('nombre', 'id'); // Pluck obtiene solo nombre e id
        return view('paquete.create', ['tipos' => $tipos]);
    }

    /*
     * Elimina un paquete de la base de datos.
     * Recibe el modelo Paquete automáticamente (Route Model Binding).
     * return: RedirectResponse
     */
    function destroy(Paquete $paquete): RedirectResponse {
        try {
            $result = $paquete->delete(); // Intentamos borrar
            $textMessage = 'El paquete se ha eliminado.';
        } catch(\Exception $e) {
            $textMessage = 'El paquete no se ha podido eliminar.';
            $result = false;
        }
        $message = [
            'mensajeTexto' => $textMessage,
        ];
        // Redirige según el resultado
        if($result) {
            return redirect()->route('main')->with($message);
        } else {
            return back()->withInput()->withErrors($message);
        }
    }

    /*
     * Muestra el formulario de edición de un paquete existente.
     * Pasa los datos del paquete actual y la lista de tipos.
     * return: View (paquete.edit)
     */
    function edit(Paquete $paquete): View {
        $tipos = Tipo::pluck('nombre', 'id');
        return view('paquete.edit', ['paquete' => $paquete, 'tipos' => $tipos]);
    }

    /*
     * Muestra el listado completo de todos los paquetes.
     * return: View (paquete.index)
     */
    function index(): View {
        $paquetes = Paquete::all(); // Recupera TODOS los paquetes
        return view('paquete.index', ['paquetes' => $paquetes]);
    }

    /*
     * Muestra los paquetes filtrados por un tipo específico.
     * Recibe el objeto Tipo (ej: Playa).
     * return: View (paquete.tipo) con paginación de 3 en 3.
     */
    function tipo(Tipo $tipo): View {
        return view('paquete.tipo', [
            'hasPagination' => true,
            'paquetes' => $tipo->paquetes()->paginate(3), // Obtiene paquetes de ese tipo
            'tipo' => $tipo
        ]);
    }

    /*
     * Muestra el detalle de un paquete específico.
     * Lógica adicional: Comprueba si el usuario lo ha RESERVADO.
     * Esto sirve para mostrar/ocultar el formulario de comentarios o el botón de reserva.
     * return: View (paquete.show)
     */
    function show(Paquete $paquete): View {
        $reservado = false;
        if(Auth::check()) {
            // Buscamos si existe una reserva de este usuario para este paquete
            $reservado = $paquete->reservas()->where('iduser', Auth::id())->exists();
        }
        return view('paquete.show', ['paquete' => $paquete, 'reservado' => $reservado]);
    }

    /*
     * Almacena un nuevo paquete en la base de datos.
     * - Usa PaqueteCreateRequest para validar los datos automáticamente antes de entrar.
     * - Asigna el usuario actual como propietario.
     * - Gestiona subida de imagen principal.
     * - Gestiona subida de galería de fotos múltiples.
     * return: RedirectResponse
     */
    function store(PaqueteCreateRequest $request): RedirectResponse {
        $paquete = new Paquete($request->all()); // Crea objeto con datos del form
        $paquete->iduser = Auth::user()->id;     // Asigna autor
        $result = false;
        try {
            $result = $paquete->save(); // Guarda el paquete básico (obtiene ID)
            $txtmessage = 'El paquete ha sido creado.';
            
            // 1. Procesar Imagen Principal
            if($request->hasFile('imagen_principal')) {
                $ruta = $this->upload($request, $paquete); // Helper para subir
                $paquete->imagen_principal = $ruta;
                $paquete->save(); // Actualiza con la ruta de la imagen
            }

            // 2. Procesar Galería de Fotos (Múltiples)
            if($request->hasFile('fotos')) {
                foreach($request->file('fotos') as $foto) {
                    // Genera nombre único
                    $nombreFoto = uniqid() . '.' . $foto->getClientOriginalExtension();
                    // Guarda en disco 'public/foto'
                    $rutaFoto = $foto->storeAs('foto', $nombreFoto, 'public');
                    
                    // Crea registro en tabla 'foto'
                    $nuevaFoto = new \App\Models\Foto();
                    $nuevaFoto->idvacacion = $paquete->id;
                    $nuevaFoto->ruta = $rutaFoto;
                    $nuevaFoto->save();
                }
            }
        } catch(UniqueConstraintViolationException $e) {
            $txtmessage = 'El título ya existe.';
        } catch(QueryException $e) {
            $txtmessage = 'Error en base de datos.';
        } catch(\Exception $e) {
            $txtmessage = 'Error inesperado.';
        }
        
        $message = ['mensajeTexto' => $txtmessage];
        
        if($result) {
            return redirect()->route('main')->with($message);
        } else {
            return back()->withInput()->withErrors($message);
        }
    }

    /*
     * Actualiza un paquete existente.
     * - Permite borrar la imagen actual.
     * - Permite subir una nueva imagen.
     * return: RedirectResponse
     */
    function update(Request $request, Paquete $paquete): RedirectResponse {
        $result = false;
        // Si el usuario marcó "borrar imagen" en el formulario
        if($request->deleteImage == 'true') {
            $paquete->imagen_principal = null;
        }
        $paquete->fill($request->all()); // Rellena con los nuevos datos
        try {
            // Si sube nueva imagen, la guardamos
            if($request->hasFile('imagen_principal')) {
                $ruta = $this->upload($request, $paquete);
                $paquete->imagen_principal = $ruta;
            }
            $result = $paquete->save();
            $txtmessage = 'El paquete ha sido actualizado.';
        } catch(UniqueConstraintViolationException $e) {
            $txtmessage = 'El título ya existe.';
        } catch(QueryException $e) {
            $txtmessage = 'Error en base de datos.';
        } catch(\Exception $e) {
            $txtmessage = 'Error inesperado.';
        }
        $message = ['mensajeTexto' => $txtmessage];
        
        if($result) {
            return redirect()->route('main')->with($message);
        } else {
            return back()->withInput()->withErrors($message);
        }
    }

    /*
     * Función privada helper para subir imagen principal.
     * Genera un nombre basado en el ID del paquete para evitar colisiones.
     * Guarda en carpeta 'paquete'.
     * return: string (ruta relativa)
     */
    private function upload(Request $request, Paquete $paquete): string {
        $image = $request->file('imagen_principal');
        $name = $paquete->id . '.' . $image->getClientOriginalExtension();
        $ruta = $image->storeAs('paquete', $name, 'public');
        return $ruta;
    }

}
