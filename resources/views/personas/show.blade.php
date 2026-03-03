@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Persona: {{ $persona->nombre }} {{ $persona->apellido }}</h1>
    <p><strong>Email:</strong> {{ $persona->email }}</p>
    <p><strong>Fecha de nacimiento:</strong> {{ $persona->fecha_nac }}</p>
    <p><strong>Dirección:</strong> {{ $persona->direccion }}</p>

    <h2>Contactos</h2>
    <a href="{{ route('personas.contactos.create', $persona) }}" class="btn btn-sm btn-primary">Agregar contacto</a>
    @include('personas.contactos.index', ['contactos' => $persona->contactos])

</div>
@endsection
