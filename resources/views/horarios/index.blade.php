@extends('layouts.app')

@section('content')
<h2>Lista de Horários</h2>

<a href="/horarios/create">Novo Horário</a>

<table border="1">
    <tr>
        <th>Professor</th>
        <th>Turma</th>
        <th>Disciplina</th>
        <th>Data</th>
        <th>Ações</th>
    </tr>

    @foreach($horarios as $h)
    <p>ID: {{ $h->id }}</p>
@endforeach
</table>
@endsection