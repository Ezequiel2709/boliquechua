<?php

namespace App\Http\Controllers;

use App\Models\Seccion;
use App\Models\Circulo;
use App\Models\SubNivel;
use App\Models\UserProgresoNivel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class QuechuaController extends Controller
{
    /**
     * Mostrar el mapa principal (tipo Duolingo).
     */
    public function index(): View
    {
        $secciones = Seccion::with(['circulos.sub_niveles' => function($q) {
            $q->orderBy('orden');
        }])->orderBy('orden')->get();
        
        $usuario = auth()->user();

        // Obtener IDs de subniveles completados
        $completados = $usuario->progresoNiveles()->pluck('sub_nivel_id')->toArray();

        $racha = $usuario->racha_dias ?? 0;
        $puntuacion = $usuario->puntuacion_total ?? 0;
        $xp = $usuario->experiencia ?? 0;
        $vidas = $usuario->vidas ?? 5;
        $nombreUsuario = $usuario->name ?? 'Usuario';
        $avatar = $usuario->avatar ?? null;

        return view('index', compact('secciones', 'completados', 'nombreUsuario', 'racha', 'puntuacion', 'xp', 'vidas', 'avatar', 'usuario'));
    }

    /**
     * Entrar a jugar un círculo específico.
     * Busca el siguiente subnivel sin completar, o juega el último si ya acabó todos.
     */
    public function juego(int $id): View|RedirectResponse
    {
        $usuario = auth()->user();
        if (($usuario->vidas ?? 5) <= 0) {
            return redirect()->route('categorias')->with('error', 'No tienes vidas suficientes. Espera a que se recarguen.');
        }

        $circulo = Circulo::with(['sub_niveles.palabras'])->findOrFail($id);
        $completados = $usuario->progresoNiveles()
            ->whereIn('sub_nivel_id', $circulo->sub_niveles->pluck('id'))
            ->pluck('sub_nivel_id')->toArray();

        $subNivelToPlay = null;
        foreach ($circulo->sub_niveles->sortBy('orden') as $sn) {
            if (!in_array($sn->id, $completados)) {
                $subNivelToPlay = $sn;
                break;
            }
        }

        if (!$subNivelToPlay) {
            // Si ya completó todos, jugar el último para practicar
            $subNivelToPlay = $circulo->sub_niveles->sortByDesc('orden')->first();
        }

        if (!$subNivelToPlay || $subNivelToPlay->palabras->isEmpty()) {
            return redirect()->route('categorias')->with('error', 'Este nivel aún no tiene contenido.');
        }

        $palabras = $subNivelToPlay->palabras;
        $sub_nivel_id = $subNivelToPlay->id;
        
        $vidas = $usuario->vidas ?? 5;
        $puntuacion = $usuario->puntuacion_total ?? 0;
        $racha = $usuario->racha_dias ?? 0;
        $nombreUsuario = $usuario->name ?? 'Usuario';

        return view('juego', compact('circulo', 'subNivelToPlay', 'palabras', 'sub_nivel_id', 'usuario', 'vidas', 'puntuacion', 'racha', 'nombreUsuario'));
    }

    /**
     * Guardar el progreso al terminar una lección.
     */
    public function guardarProgreso(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'puntos' => ['required', 'integer', 'min:0'],
            'vidas' => ['required', 'integer', 'min:0', 'max:5'],
            'sub_nivel_id' => ['required', 'integer']
        ]);

        /** @var \App\Models\User $usuario */
        $usuario = auth()->user();

        if ($usuario) {
            // Guardar o actualizar progreso de nivel
            UserProgresoNivel::firstOrCreate([
                'user_id' => $usuario->id,
                'sub_nivel_id' => $validated['sub_nivel_id']
            ]);

            $usuario->puntuacion_total = ($usuario->puntuacion_total ?? 0) + $validated['puntos'];
            $usuario->experiencia = ($usuario->experiencia ?? 0) + 15; // +15 XP por lección completada
            $usuario->vidas = $validated['vidas'];
            
            // Calcular racha real
            $hoy = Carbon::now()->startOfDay();
            if (!$usuario->ultimo_juego_at) {
                $usuario->racha_dias = 1;
            } else {
                $ultimoDia = Carbon::parse($usuario->ultimo_juego_at)->startOfDay();
                $diff = $ultimoDia->diffInDays($hoy);
                
                if ($diff == 1) {
                    $usuario->racha_dias += 1;
                } elseif ($diff > 1) {
                    $usuario->racha_dias = 1; // Perdió la racha
                }
            }
            $usuario->ultimo_juego_at = Carbon::now();

            $usuario->save();

            return response()->json([
                'success' => true,
                'puntuacion_total' => $usuario->puntuacion_total,
                'experiencia' => $usuario->experiencia,
                'vidas' => $usuario->vidas,
                'racha_dias' => $usuario->racha_dias,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Usuario no autenticado'], 401);
    }
}