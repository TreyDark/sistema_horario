<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disciplina;

class DisciplinaController extends Controller
{
    public function create()
    {
        return view('disciplinas.create');
    }

    public function store(Request $request)
    {
        Disciplina::create([
            'nome' => $request->nome
        ]);

        return redirect('/dashboard');
    }
}