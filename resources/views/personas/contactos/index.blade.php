<table class="table table-sm">
    <thead>
        <tr><th>Tipo</th><th>Número</th><th>Descripción</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    @foreach($contactos as $c)
        <tr>
            <td>{{ $c->tipo }}</td>
            <td>{{ $c->numero }}</td>
            <td>{{ $c->descripcion }}</td>
            <td>
                <a href="{{ route('personas.contactos.edit', [$persona, $c]) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('personas.contactos.destroy', [$persona, $c]) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Borrar</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@if(method_exists($contactos,'links'))
    {{ $contactos->links() }}
@endif
