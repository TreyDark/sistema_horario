@foreach($turmas as $t)
    <p>{{ $t->nome }} - {{ $t->curso->nome ?? 'Sem curso' }}</p>
@endforeach