<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Circulo extends Model
{
    protected $table = 'circulos';
    protected $fillable = ['seccion_id', 'nombre', 'icono', 'orden'];

    public function seccion()
    {
        return $this->belongsTo(Seccion::class, 'seccion_id');
    }

    public function sub_niveles()
    {
        return $this->hasMany(SubNivel::class, 'circulo_id');
    }
}
