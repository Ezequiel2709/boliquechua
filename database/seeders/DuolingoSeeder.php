<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DuolingoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar para poder ejecutarlo varias veces si es necesario
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \App\Models\Seccion::truncate();
        \App\Models\Circulo::truncate();
        \App\Models\SubNivel::truncate();
        \App\Models\Palabra::whereNotNull('sub_nivel_id')->delete(); // limpiar palabras de seeder
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $seccion1 = \App\Models\Seccion::create(['nombre' => 'Unidad 1: Fundamentos', 'orden' => 1]);
        $cat = \App\Models\Categoria::firstOrCreate(['id' => 1], ['nombre' => 'General', 'icono' => '📚']);
        
        $circulos = [
            ['nombre' => 'Saludos', 'icono' => '👋'],
            ['nombre' => 'Presentación', 'icono' => '👤'],
            ['nombre' => 'Números', 'icono' => '🔢'],
            ['nombre' => 'Familia', 'icono' => '👨‍👩‍👦'],
            ['nombre' => 'Animales', 'icono' => '🐶'],
        ];

        foreach ($circulos as $index => $cData) {
            $circulo = \App\Models\Circulo::create([
                'seccion_id' => $seccion1->id,
                'nombre' => $cData['nombre'],
                'icono' => $cData['icono'],
                'orden' => $index + 1
            ]);

            // Crear 3 sub-niveles por círculo
            for ($i = 1; $i <= 3; $i++) {
                $sub = \App\Models\SubNivel::create([
                    'circulo_id' => $circulo->id,
                    'orden' => $i
                ]);

                // Asignar un par de palabras al subnivel
                \App\Models\Palabra::create([
                    'categoria_id' => $cat->id,
                    'sub_nivel_id' => $sub->id,
                    'palabra_quechua' => 'Imaynalla ' . $cData['nombre'] . ' L' . $i . 'A',
                    'palabra_espanol' => 'Hola ' . $cData['nombre'] . ' L' . $i . 'A',
                    'nivel_dificultad' => $i,
                    'puntos' => 10
                ]);
                \App\Models\Palabra::create([
                    'categoria_id' => $cat->id,
                    'sub_nivel_id' => $sub->id,
                    'palabra_quechua' => 'Allinllachu ' . $cData['nombre'] . ' L' . $i . 'B',
                    'palabra_espanol' => '¿Estás bien? ' . $cData['nombre'] . ' L' . $i . 'B',
                    'nivel_dificultad' => $i,
                    'puntos' => 10
                ]);
            }
        }
    }
}
