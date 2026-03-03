@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Persona</h1>
    <form action="{{ route('personas.update', $persona) }}" method="POST">
        @csrf
        @method('PUT')
        @include('personas._form')
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection
