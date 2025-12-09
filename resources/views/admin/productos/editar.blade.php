@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Editar Producto</h1>
    <a href="{{ route('admin.productos.index') }}" class="btn-primary" style="background: #e5e7eb; color: #111;">
        ← Volver
    </a>
</div>

<form action="{{ route('admin.productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data" class="form-grid">
    @csrf
    @method('PUT')
    
    <div class="form-section">
        <div class="form-group">
            <label class="form-label">Nombre del Producto</label>
            <input type="text" name="nombre" class="form-control" required value="{{ old('nombre', $producto->nombre) }}">
        </div>

        <div class="form-group">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control">{{ old('descripcion', $producto->descripcion) }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Precio Base ($)</label>
                <input type="number" step="0.01" name="precio_base" class="form-control" required value="{{ old('precio_base', $producto->precio_base) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Stock (Variante Principal)</label>
                <input type="number" name="stock_inicial" class="form-control" required value="{{ $stockActual }}">
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-group">
            <label class="form-label">Categoría</label>
            <select name="categoria_id" class="form-control" required>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ $producto->categoria_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Marca</label>
            <select name="marca_id" class="form-control" required>
                @foreach($marcas as $marca)
                    <option value="{{ $marca->id }}" {{ $producto->marca_id == $marca->id ? 'selected' : '' }}>
                        {{ $marca->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Imagen Actual</label>
            <div class="image-preview-box" style="height: 150px; margin-bottom: 10px;">
                <img src="{{ $producto->imagen_principal }}" alt="Actual">
            </div>
            <label class="form-label">Cambiar Imagen (Opcional)</label>
            <input type="file" name="imagen" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label class="form-label">Estado</label>
            <select name="esta_activo" class="form-control">
                <option value="1" {{ $producto->esta_activo ? 'selected' : '' }}>Publicado</option>
                <option value="0" {{ !$producto->esta_activo ? 'selected' : '' }}>Borrador</option>
            </select>
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 20px;">
            Actualizar Producto
        </button>
    </div>
</form>
@endsection