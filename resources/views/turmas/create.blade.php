@extends('layouts.app')

@if(session('success'))
    <div style="background: green; color: white; padding: 10px; margin-bottom: 10px;">
        {{ session('success') }}
    </div>
@endif

@section('content')
<h2>Criar Turma</h2>

<form method="POST" action="/turmas">
    @csrf

    <input type="text" name="nome">

    <select name="curso_id" required>

    @foreach($cursos as $c)
        <option value="{{ $c->id }}">
            {{ $c->nome }}
        </option>
    @endforeach

</select>
    <button type="submit">Salvar</button>
</form>

@endsection