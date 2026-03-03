<div class="mb-3">
    <label for="tipo" class="form-label">Tipo</label>
    <select name="tipo" class="form-control" required>
        @foreach(['fijo','movil','trabajo','otro'] as $tipo)
            <option value="{{ $tipo }}" @if(old('tipo', $contacto->tipo ?? '')==$tipo) selected @endif>{{ ucfirst($tipo) }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label for="numero" class="form-label">Número</label>
    <input type="text" name="numero" class="form-control" value="{{ old('numero', $contacto->numero ?? '') }}" required>
</div>
<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>
    <input type="text" name="descripcion" class="form-control" value="{{ old('descripcion', $contacto->descripcion ?? '') }}">
</div>
