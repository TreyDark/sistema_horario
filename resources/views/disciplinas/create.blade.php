@extends('layouts.app')

@section('content')
<h2>Criar Disciplina</h2>

<form method="POST" action="/disciplinas">
    @csrf
    <input type="text" name="nome" placeholder="Nome da disciplina">
    <button>Salvar</button>
</form>
@endsection