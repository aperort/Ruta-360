<?php

namespace Database\Seeders;

use App\Models\Tipo;
use Illuminate\Database\Seeder;

class TipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = ['Playa', 'Crucero', 'Excursión', 'Montaña', 'Ciudad', 'Aventura'];

        foreach ($tipos as $tipo) {
            Tipo::create(['nombre' => $tipo]); // 'name' -> 'nombre'
        }
    }
}
