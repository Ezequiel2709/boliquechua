<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProgresoNivel extends Model
{
    protected $table = 'user_progreso_niveles';
    protected $fillable = ['user_id', 'sub_nivel_id', 'completado_at'];
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subNivel()
    {
        return $this->belongsTo(SubNivel::class, 'sub_nivel_id');
    }
}
