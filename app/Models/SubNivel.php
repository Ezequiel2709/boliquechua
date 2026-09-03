<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubNivel extends Model
{
    protected $table = 'sub_niveles';
    protected $fillable = ['circulo_id', 'orden'];

    public function circulo()
    {
        return $this->belongsTo(Circulo::class, 'circulo_id');
    }

    public function palabras()
    {
        return $this->hasMany(Palabra::class, 'sub_nivel_id');
    }
}
