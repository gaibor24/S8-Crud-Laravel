<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" class="form-control" name="nombre" value="{{ old('nombre', $persona->nombre ?? '') }}" required>
</div>
<div class="mb-3">
    <label for="apellido" class="form-label">Apellido</label>
    <input type="text" class="form-control" name="apellido" value="{{ old('apellido', $persona->apellido ?? '') }}">
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" name="email" value="{{ old('email', $persona->email ?? '') }}">
</div>
<div class="mb-3">
    <label for="fecha_nac" class="form-label">Fecha de nacimiento</label>
    <input type="date" class="form-control" name="fecha_nac" value="{{ old('fecha_nac', $persona->fecha_nac ?? '') }}">
</div>
<div class="mb-3">
    <label for="direccion" class="form-label">Dirección</label>
    <input type="text" class="form-control" name="direccion" value="{{ old('direccion', $persona->direccion ?? '') }}">
</div>
