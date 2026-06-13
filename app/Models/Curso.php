<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Curso extends Model
{
    protected $fillable = [
        'nome',
        'coordenador_id'
    ];

    public function coordenador()
    {
        return $this->belongsTo(User::class, 'coordenador_id');
    }
}