@extends('layouts.app')

@section('content')
<h2>Novo Horário</h2>
@if(session('error'))

    <div style="
        background:red;
        color:white;
        padding:10px;
        margin-bottom:10px;
    ">
        {{ session('error') }}
    </div>

@endif

@if(session('success'))

    <div style="
        background:green;
        color:white;
        padding:10px;
        margin-bottom:10px;
    ">
        {{ session('success') }}
    </div>

@endif
<form method="POST" action="/horarios">
    @csrf

    <select name="professor_id" required>
        <option value="">Selecione professor</option>
        @foreach($professores as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
        @endforeach
    </select>

    <select name="turma_id" required>
        <option value="">Selecione turma</option>
        @foreach($turmas as $t)
            <option value="{{ $t->id }}">{{ $t->nome }}</option>
        @endforeach
    </select>

    <select name="disciplina_id" required>
        <option value="">Selecione disciplina</option>
        @foreach($disciplinas as $d)
            <option value="{{ $d->id }}">{{ $d->nome }}</option>
        @endforeach
    </select>

    <input type="date" name="data" required>
    <input type="time" name="hora_inicio" required>
    <input type="time" name="hora_fim" required>

    <button type="submit">Salvar</button>
</form>
@endsection