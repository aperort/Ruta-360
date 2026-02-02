<?php

namespace App\Http\Controllers;

// Importamos el modelo Reserva para interactuar con la tabla 'reserva'.
use App\Models\Reserva;
use Illuminate\Http\Request;
// Importamos Auth para gestionar la sesión del usuario.
use Illuminate\Support\Facades\Auth;

/*
 * Controlador de Reservas.
 * Gestiona la lógica para que los usuarios reserven paquetes.
 */
class ReservaController extends Controller
{
    /*
     * Almacena una nueva reserva en la base de datos.
     * INPUT: Request con 'idvacacion'.
     * LÓGICA:
     * 1. Verifica autenticación.
     * 2. Valida que el paquete exista.
     * 3. Verifica que NO exista ya una reserva para este usuario y paquete (evitar duplicados).
     * 4. Crea el registro.
     * RETURN: Redirección con mensaje de éxito o error.
     */
    public function store(Request $request)
    {
        // 1. Seguridad: Solo usuarios logueados pueden reservar.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Validación: El 'idvacacion' debe venir y existir en la tabla 'paquete'.
        $validated = $request->validate([
            'idvacacion' => 'required|exists:paquete,id',
        ]);

        // 3. Negocio: Comprobar duplicados.
        // Buscamos si ya existe una fila con este usuario y este paquete.
        $existe = Reserva::where('iduser', Auth::id())
                         ->where('idvacacion', $validated['idvacacion'])
                         ->exists();

        // Si ya existe, devolvemos al usuario atrás con un mensaje.
        if ($existe) {
            return back()->with('mensajeTexto', 'Ya has reservado este paquete.');
        }

        // 4. Creación del registro.
        $reserva = new Reserva();
        $reserva->iduser = Auth::id(); // Usuario actual
        $reserva->idvacacion = $validated['idvacacion']; // Paquete validado
        
        try {
            // Intentamos guardar en BD.
            $reserva->save();
            // Si funciona, mensaje de éxito.
            return back()->with('mensajeTexto', 'Paquete reservado con éxito.');
        } catch (\Exception $e) {
            // Si falla (error BD, conexión...), mensaje de error genérico.
            return back()->withErrors(['mensajeTexto' => 'Error al realizar la reserva.']);
        }
    }
}
