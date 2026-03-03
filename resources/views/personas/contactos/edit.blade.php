@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar contacto</h1>
    <form action="{{ route('personas.contactos.update', [$persona, $contacto]) }}" method="POST">
        @csrf
        @method('PUT')
        @include('personas.contactos._form')
        <button class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection
