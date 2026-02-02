<?php

namespace Database\Seeders;

use App\Models\Tipo;
use App\Models\Paquete;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaqueteSeeder extends Seeder {
    
    public function run(): void {
        $faker = Factory::create();
        
        // Prepare images source directory
        $sourceDir = database_path('seeders/img/paquetes');
        $availableImages = [];
        
        if (file_exists($sourceDir)) {
            $files = glob($sourceDir . '/*.*'); // Get all files
            foreach ($files as $file) {
                // Copy file to storage to ensure it's available
                $filename = basename($file);
                $destinationPath = storage_path('app/public/' . $filename);
                
                // Ensure directory exists
                if (!file_exists(dirname($destinationPath))) {
                    mkdir(dirname($destinationPath), 0755, true);
                }
                
                copy($file, $destinationPath);
                $availableImages[] = $filename;
            }
        }

        // Map types to specific images
        $typeImageMap = [
            'Playa' => 'playa.jpg',
            'Crucero' => 'crucero.jpg',
            'Excursión' => 'excursion.jpg',
            'Montaña' => 'montaña.jpg',
            'Ciudad' => 'ciudad.jpg',
            'Aventura' => 'aventura.jpg',
        ];

        // Get all types
        $tipos = Tipo::all();
        
        if($tipos->isEmpty()) {
            return;
        }

        for ($i=0; $i < 50; $i++) { 
           $tipo = $tipos->random(); // Get a random Type model
           
           $pais = $faker->country(); 
           $titulo = $faker->unique()->city() . ' Tour';
           
           $paquete = new Paquete();
           $paquete->pais = $pais;
           $paquete->titulo = $titulo;
           $paquete->idtipo = $tipo->id; 
           $paquete->iduser = 1;
           $paquete->descripcion = $faker->sentence(20);
           $paquete->precio = rand(100, 5000); 
           
           // Assign image based on type
           $typeName = $tipo->nombre;
           if (isset($typeImageMap[$typeName])) {
               $imageName = $typeImageMap[$typeName];
               // Verify it exists in our available/copied images list to avoid broken links
               if (in_array($imageName, $availableImages)) {
                   $paquete->imagen_principal = $imageName;
               } else {
                    // Fallback to random if specific image missing
                    if (!empty($availableImages)) {
                        $paquete->imagen_principal = $availableImages[array_rand($availableImages)];
                    }
               }
           } else {
               // Fallback if type not in map
               if (!empty($availableImages)) {
                   $paquete->imagen_principal = $availableImages[array_rand($availableImages)];
               }
           }
           
           $paquete->save();
        }
    }
}
