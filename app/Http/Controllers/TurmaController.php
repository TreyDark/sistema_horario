<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Turma;

class TurmaController extends Controller
{
  public function create()
{
    $cursos = \App\Models\Curso::where('coordenador_id', auth()->id())->get();

    return view('turmas.create', compact('cursos'));
}
   public function store(Request $request)
{
    $request->validate([
        'nome' => 'required',
        'curso_id' => 'required'
    ]);

    // Buscar curso
    $curso = \App\Models\Curso::find($request->curso_id);

    // Verificar se pertence ao coordenador logado
    if ($curso->coordenador_id != auth()->id()) {
        abort(403);
    }

    // Criar turma
    \App\Models\Turma::create([
        'nome' => $request->nome,
        'curso_id' => $request->curso_id,
    ]);

    return redirect()->back()->with('success', 'Turma criada com sucesso!');
}
public function index()
{
    $turmas = \App\Models\Turma::with('curso')->get();
    return view('turmas.index', compact('turmas'));
}
}