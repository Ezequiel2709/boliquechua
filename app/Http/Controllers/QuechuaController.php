<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuechuaController extends Controller
{
    // Mostrar todas las categorías
    public function index()
    {
        // Obtener las categorías
        $categorias = DB::table('categorias')->orderBy('orden')->get();
        
        // Obtener el usuario que está logueado
        $usuario = auth()->user();
        
        // Valores por defecto si el usuario no tiene estas columnas aún
        $racha = $usuario->racha_dias ?? 0;
        $puntuacion = $usuario->puntuacion_total ?? 0;
        $vidas = $usuario->vidas ?? 5;
        $nombreUsuario = $usuario->name ?? 'Usuario';
        
        // Enviar los datos a la vista
        return view('index', compact('categorias', 'nombreUsuario', 'racha', 'puntuacion', 'vidas'));
    }

    // Mostrar juego de una categoría específica
    public function juego($id)
    {
        $categoria = DB::table('categorias')->where('id', $id)->first();
        $palabras = DB::table('palabras')->where('categoria_id', $id)->get();
        
        if (!$categoria) {
            return redirect('/');
        }
        
        return view('juego', compact('categoria', 'palabras'));
    }
}