@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Personas</h1>
    <a href="{{ route('personas.create') }}" class="btn btn-primary mb-3">Nueva Persona</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            @foreach($personas as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->nombre }} {{ $p->apellido }}</td>
                <td>{{ $p->email }}</td>
                <td>
                    <a href="{{ route('personas.show',$p) }}" class="btn btn-sm btn-info">Ver</a>
                    <a href="{{ route('personas.edit',$p) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('personas.destroy',$p) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $personas->links() }}
</div>
@endsection
