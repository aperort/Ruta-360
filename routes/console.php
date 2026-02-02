<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Rutas de Consola (Artisan)
|--------------------------------------------------------------------------
| Aquí se definen los comandos de cierre (closure based commands).
| 'php artisan inspire' muestra una frase inspiradora.
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Muestra una cita inspiradora');
