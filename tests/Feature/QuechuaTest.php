<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Palabra;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuechuaTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_categorias(): void
    {
        $response = $this->get('/categorias');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_categorias(): void
    {
        $user = User::factory()->create();
        Categoria::create(['nombre' => 'Saludos', 'icono' => '👋', 'orden' => 1]);

        $response = $this->actingAs($user)->get('/categorias');

        $response->assertStatus(200);
        $response->assertSee('Saludos');
    }

    public function test_authenticated_user_can_access_juego(): void
    {
        $user = User::factory()->create();
        $cat = Categoria::create(['nombre' => 'Animales', 'icono' => '🦙', 'orden' => 1]);
        Palabra::create([
            'categoria_id' => $cat->id,
            'palabra_quechua' => 'Allqu',
            'palabra_espanol' => 'Perro',
            'nivel_dificultad' => 1,
            'puntos' => 10,
        ]);

        $response = $this->actingAs($user)->get("/juego/{$cat->id}?modo=flashcards");

        $response->assertStatus(200);
        $response->assertSee('Animales');
        $response->assertSee('Allqu');
    }

    public function test_user_can_save_game_progress(): void
    {
        $user = User::factory()->create([
            'puntuacion_total' => 50,
            'vidas' => 5,
            'racha_dias' => 0,
        ]);

        $response = $this->actingAs($user)->postJson('/guardar-progreso', [
            'puntos' => 30,
            'vidas' => 4,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'puntuacion_total' => 80,
            'vidas' => 4,
            'racha_dias' => 1,
        ]);

        $this->assertEquals(80, $user->fresh()->puntuacion_total);
        $this->assertEquals(4, $user->fresh()->vidas);
        $this->assertEquals(1, $user->fresh()->racha_dias);
    }
}
