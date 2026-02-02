<?php

use App\Http\Controllers\ImagenController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\ReservaController; // Controlador para gestionar las reservas
use Illuminate\Support\Facades\Route; // Importamos la clase Route de Laravel para definir las rutas

// --------------------------------------------------------------------------
// HERRAMIENTAS DE DESARROLLO
// --------------------------------------------------------------------------
// Ruta para ver un visor de logs (registros de errores) del sistema.
// Útil para depurar cuando algo falla.
Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);

// --------------------------------------------------------------------------
// PÁGINAS PRINCIPALES (ACCESO PÚBLICO)
// --------------------------------------------------------------------------
// Ruta raíz ('/'). Cuando entras a la web, ejecuta el método 'main' del MainController.
// Este método se encarga de buscar los paquetes y mostrarlos en la portada.
Route::get('/', [MainController::class, 'main'])->name('main');

// Ruta '/about'. Muestra la página estática de "Quiénes Somos".
Route::get('about', [MainController::class, 'about'])->name('about');

// Ruta '/spa'. Muestra una página de aplicación de una sola página (Single Page Application).
Route::get('spa', [MainController::class, 'spa'])->name('spa');

// --------------------------------------------------------------------------
// GESTIÓN DE IMÁGENES
// --------------------------------------------------------------------------
// Ruta dinámica para ver imágenes. '{id}' es un parámetro variable.
// Llama al método 'imagen' del ImagenController para buscar y devolver la foto correspondiente.
Route::get('imagen/{id}', [ImagenController::class, 'imagen'])->name('imagen.imagen');

// --------------------------------------------------------------------------
// GESTIÓN DE PAQUETES (ZONA PRIVADA)
// --------------------------------------------------------------------------
// Aquí usamos un 'middleware' (un portero de seguridad).
// ['auth', 'admin'] significa que SOLO pueden pasar usuarios LOGUEADOS y que sean ADMIN.
Route::middleware(['auth', 'admin'])->group(function () {
    // Definimos rutas de tipo 'resource' (recurso) para 'paquete'.
    // Esto crea automáticamente rutas para crear, guardar, editar, actualizar y borrar.
    // .except(['index', 'show']) significa que EXCLUIMOS las rutas de ver lista y ver detalle de aquí,
    // porque esas queremos que sean públicas.
    Route::resource('paquete', PaqueteController::class)->except(['index', 'show']);
});

// --------------------------------------------------------------------------
// VISTA DE PAQUETES (ZONA PÚBLICA)
// --------------------------------------------------------------------------
// Definimos las rutas 'resource' restantes para 'paquete'.
// .only(['index', 'show']) significa que aquí SOLO creamos las rutas para:
// 1. 'index': Ver el listado de todos los paquetes.
// 2. 'show': Ver el detalle de un paquete concreto.
// Al estar fuera del middleware anterior, cualquiera puede verlos.
Route::resource('paquete', PaqueteController::class)->only(['index', 'show']);

// Ruta específica para filtrar paquetes por tipo (ej. ver solo los de 'Playa').
// '{tipo}' es el parámetro que indica qué categoría queremos ver.
Route::get('paquete/tipo/{tipo}', [PaqueteController::class, 'tipo'])->name('paquete.tipo');

// --------------------------------------------------------------------------
// GESTIÓN DE USUARIOS (SOLO ADMIN)
// --------------------------------------------------------------------------
// Ruta 'resource' completa para usuarios.
// Permite al admin ver lista, crear, editar y borrar usuarios.
// La seguridad de quién entra aquí se gestiona dentro del UserController (en su constructor).
Route::resource('user', UserController::class);

// --------------------------------------------------------------------------
// COMENTARIOS
// --------------------------------------------------------------------------
// Ruta POST para guardar un nuevo comentario.
// POST se usa cuando enviamos datos de un formulario.
Route::post('comentario', [ComentarioController::class, 'store'])->name('comentario.store');

// Ruta GET para mostrar el formulario de editar un comentario existente.
Route::get('comentario/{comentario}/edit', [ComentarioController::class, 'edit'])->name('comentario.edit');

// Ruta PUT para actualizar (guardar los cambios) de un comentario editado.
// PUT se usa para modificaciones.
Route::put('comentario/{comentario}', [ComentarioController::class, 'update'])->name('comentario.update');

// Ruta DELETE para borrar un comentario propio.
Route::delete('comentario/{comentario}', [ComentarioController::class, 'destroy'])->name('comentario.destroy');

// --------------------------------------------------------------------------
// RESERVAS
// --------------------------------------------------------------------------
// Ruta POST para realizar una reserva.
// .middleware('auth') asegura que solo los usuarios registrados y logueados puedan reservar.
Route::post('reserva', [ReservaController::class, 'store'])->name('reserva.store')->middleware('auth');

// --------------------------------------------------------------------------
// AUTENTICACIÓN Y PERFIL DE USUARIO
// --------------------------------------------------------------------------
// Genera automáticamente todas las rutas necesarias para login, registro y olvido de contraseña.
// ['verify' => true] habilita el sistema de verificación de correo electrónico.
Auth::routes(['verify' => true]);

// Ruta '/home'. Es el panel personal del usuario.
// Protegida por dos middlewares:
// 1. 'auth': Debes estar logueado.
// 2. 'verified': Debes haber confirmado tu email pinchando en el enlace que te enviamos.
Route::get('home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware(['auth', 'verified']);

// Ruta para ver el formulario de editar tus datos personales.
Route::get('home/edit', [App\Http\Controllers\HomeController::class, 'edit'])->name('home.edit');

// Ruta PUT para guardar los cambios de tus datos personales.
Route::put('home', [App\Http\Controllers\HomeController::class, 'update'])->name('home.update');