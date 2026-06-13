<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Turma;
use App\Models\Disciplina;
use App\Models\Horario;

class HorarioController extends Controller
{
    // 📌 LISTAR
    public function index()
    {
       $horarios = Horario::all();

        return view('horarios.index', compact('horarios'));
    }

    // 📌 FORMULÁRIO
    public function create()
    {
        return view('horarios.create', [
            'professores' => User::where('role', 'professor')->get(),
            'turmas' => Turma::all(),
            'disciplinas' => Disciplina::all(),
        ]);
    }

    // 📌 GUARDAR
    public function store(Request $request)
{
    $request->validate([
        'professor_id' => 'required',
        'turma_id' => 'required',
        'disciplina_id' => 'required',
        'data' => 'required',
        'hora_inicio' => 'required',
        'hora_fim' => 'required',
    ]);

    // Verificar hora inválida
    if ($request->hora_inicio >= $request->hora_fim) {

        return redirect()->back()
            ->with('error', 'Hora final deve ser maior!');
    }

    // Verificar conflito do professor
    $conflitoProfessor = Horario::where('professor_id', $request->professor_id)
        ->where('data', $request->data)
        ->where(function ($query) use ($request) {

            $query->whereBetween('hora_inicio', [
                $request->hora_inicio,
                $request->hora_fim
            ])

            ->orWhereBetween('hora_fim', [
                $request->hora_inicio,
                $request->hora_fim
            ]);
        })
        ->exists();

    if ($conflitoProfessor) {

        return redirect()->back()
            ->with('error', 'Professor já possui aula neste horário!');
    }

    // Verificar conflito da turma
    $conflitoTurma = Horario::where('turma_id', $request->turma_id)
        ->where('data', $request->data)
        ->where(function ($query) use ($request) {

            $query->whereBetween('hora_inicio', [
                $request->hora_inicio,
                $request->hora_fim
            ])

            ->orWhereBetween('hora_fim', [
                $request->hora_inicio,
                $request->hora_fim
            ]);
        })
        ->exists();

    if ($conflitoTurma) {

        return redirect()->back()
            ->with('error', 'Turma já possui aula neste horário!');
    }

    // Criar horário
    Horario::create([
        'professor_id' => $request->professor_id,
        'turma_id' => $request->turma_id,
        'disciplina_id' => $request->disciplina_id,
        'data' => $request->data,
        'hora_inicio' => $request->hora_inicio,
        'hora_fim' => $request->hora_fim,
    ]);

    return redirect()->back()
        ->with('success', 'Horário criado com sucesso!');
}
public function calendario()
{
    $horarios = \App\Models\Horario::with('professor', 'turma', 'disciplina')->get();

    $eventos = [];

    foreach ($horarios as $h) {

        $eventos[] = [
            'title' => $h->disciplina->nome . ' - ' . $h->turma->nome,
            'start' => $h->data . 'T' . $h->hora_inicio,
            'end'   => $h->data . 'T' . $h->hora_fim,
            'color' => $this->getCorDisciplina($h->disciplina->id),
        ];
    }

    return response()->json($eventos);
}
private function getCorDisciplina($id)
{
    $cores = [
        '#ff5733', // vermelho
        '#33c1ff', // azul
        '#33ff57', // verde
        '#a833ff', // roxo
        '#ff33a8', // rosa
        '#f1c40f'  // amarelo
    ];

    return $cores[$id % count($cores)];
}
}