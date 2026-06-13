<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Turma;
use App\Models\Disciplina;
use App\Models\Presenca;

class Horario extends Model
{
    protected $fillable = [
        'professor_id',
        'turma_id',
        'disciplina_id',
        'data',
        'hora_inicio',
        'hora_fim'
    ];

    public function professor()
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }

    public function presenca()
    {
        return $this->hasOne(Presenca::class);
    }
}