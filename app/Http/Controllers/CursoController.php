<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\User;
use Illuminate\Http\Request;

class CursoController extends Controller
{
 public function create()
    {
    return view('cursos.create', [
        'coordenadores' => User::where('role', 'coordenador')->get()
    ]);
}

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'coordenador_id' => 'required'
        ]);

        Curso::create([
            'nome' => $request->nome,
            'coordenador_id' => $request->coordenador_id,
        ]);

        return redirect()->back()->with('success', 'Curso criado com sucesso!');
    }
}
