@if(session('success'))
    <div style="background:green;color:white;padding:10px;">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="/users">
    @csrf

    <input type="text" name="name" placeholder="Nome" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Senha" required>

    <select name="role" id="role">
        <option value="professor">Professor</option>
        <option value="coordenador">Coordenador</option>
        <option value="admin">Admin</option>
    </select>

    <select name="curso_id">
        <option value="">Selecione curso</option>

        @foreach($cursos as $c)
            <option value="{{ $c->id }}">
                {{ $c->nome }}
            </option>
        @endforeach
    </select>

    <button type="submit">
        Criar Utilizador
    </button>
</form>