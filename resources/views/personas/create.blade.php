@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Persona</h1>
    <form action="{{ route('personas.store') }}" method="POST">
        @csrf
        @include('personas._form')
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
@endsection
