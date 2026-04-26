<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PalabraSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('palabras')->insert([
            // Saludos (categoria_id = 1)
            ['categoria_id' => 1, 'palabra_quechua' => 'Rimaykullayki', 'palabra_espanol' => 'Hola', 'nivel_dificultad' => 1, 'puntos' => 10],
            ['categoria_id' => 1, 'palabra_quechua' => 'Rayku', 'palabra_espanol' => 'Gracias', 'nivel_dificultad' => 1, 'puntos' => 10],
            // Animales (categoria_id = 2)
            ['categoria_id' => 2, 'palabra_quechua' => 'Allqu', 'palabra_espanol' => 'Perro', 'nivel_dificultad' => 1, 'puntos' => 10],
            ['categoria_id' => 2, 'palabra_quechua' => 'Llama', 'palabra_espanol' => 'Llama', 'nivel_dificultad' => 1, 'puntos' => 10],
            ['categoria_id' => 2, 'palabra_quechua' => 'Puma', 'palabra_espanol' => 'León andino', 'nivel_dificultad' => 2, 'puntos' => 20],
            // Cuerpo (categoria_id = 3)
            ['categoria_id' => 3, 'palabra_quechua' => 'Uma', 'palabra_espanol' => 'Cabeza', 'nivel_dificultad' => 1, 'puntos' => 10],
            ['categoria_id' => 3, 'palabra_quechua' => "Mak'illa", 'palabra_espanol' => 'Mano', 'nivel_dificultad' => 1, 'puntos' => 10],
            ['categoria_id' => 3, 'palabra_quechua' => 'Ñawi', 'palabra_espanol' => 'Ojo', 'nivel_dificultad' => 1, 'puntos' => 10],
            // Colores (categoria_id = 4)
            ['categoria_id' => 4, 'palabra_quechua' => 'Yuraq', 'palabra_espanol' => 'Blanco', 'nivel_dificultad' => 1, 'puntos' => 10],
            ['categoria_id' => 4, 'palabra_quechua' => 'Yana', 'palabra_espanol' => 'Negro', 'nivel_dificultad' => 1, 'puntos' => 10],
            ['categoria_id' => 4, 'palabra_quechua' => 'Puka', 'palabra_espanol' => 'Rojo', 'nivel_dificultad' => 1, 'puntos' => 10],
            // Emociones (categoria_id = 5)
            ['categoria_id' => 5, 'palabra_quechua' => 'Kusisqa', 'palabra_espanol' => 'Feliz', 'nivel_dificultad' => 1, 'puntos' => 10],
            ['categoria_id' => 5, 'palabra_quechua' => 'Llakisqa', 'palabra_espanol' => 'Triste', 'nivel_dificultad' => 1, 'puntos' => 10],
            // Expresiones (categoria_id = 6)
            ['categoria_id' => 6, 'palabra_quechua' => 'Alinchu', 'palabra_espanol' => '¿Está bien?', 'nivel_dificultad' => 1, 'puntos' => 15],
            ['categoria_id' => 6, 'palabra_quechua' => 'Sumaq', 'palabra_espanol' => 'Hermoso', 'nivel_dificultad' => 1, 'puntos' => 10],
        ]);
    }
}