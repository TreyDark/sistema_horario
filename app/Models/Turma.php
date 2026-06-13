<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Curso;
use App\Models\Horario;

class Turma extends Model
{
    protected $fillable = ['nome', 'curso_id'];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }
}