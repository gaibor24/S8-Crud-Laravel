@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Agregar contacto para {{ $persona->nombre }}</h1>
    <form action="{{ route('personas.contactos.store', $persona) }}" method="POST">
        @csrf
        @include('personas.contactos._form')
        <button class="btn btn-primary">Guardar</button>
    </form>
</div>
@endsection
