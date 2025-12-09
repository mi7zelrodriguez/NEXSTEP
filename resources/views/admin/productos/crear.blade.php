@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Nuevo Producto</h1>
    <a href="{{ route('admin.productos.index') }}" class="btn-primary" style="background: #e5e7eb; color: #111;">
        ← Volver
    </a>
</div>

<form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
    @csrf
    
    <div class="form-section">
        <div class="form-group">
            <label class="form-label">Nombre del Producto</label>
            <input type="text" name="nombre" class="form-control" required placeholder="Ej. Nike Air Max 90" value="{{ old('nombre') }}">
            @error('nombre') <span style="color:red; font-size:0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" placeholder="Detalles del producto...">{{ old('descripcion') }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Precio Base ($)</label>
                <input type="number" step="0.01" name="precio_base" class="form-control" required placeholder="0.00" value="{{ old('precio_base') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Stock Inicial (Variante Default)</label>
                <input type="number" name="stock_inicial" class="form-control" required placeholder="0" value="{{ old('stock_inicial') }}">
                <small style="color:#666">Se creará una talla 'STD' automáticamente.</small>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-group">
            <label class="form-label">Categoría</label>
            <select name="categoria_id" class="form-control" required>
                <option value="">Seleccionar...</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Marca</label>
            <select name="marca_id" class="form-control" required>
                <option value="">Seleccionar...</option>
                @foreach($marcas as $marca)
                    <option value="{{ $marca->id }}" {{ old('marca_id') == $marca->id ? 'selected' : '' }}>
                        {{ $marca->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Imagen Principal</label>
            <div class="image-preview-box">
                <span>📷 Subir Imagen</span>
            </div>
            <input type="file" name="imagen" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label class="form-label">Estado</label>
            <select name="esta_activo" class="form-control">
                <option value="1">Publicado (Visible)</option>
                <option value="0">Borrador (Oculto)</option>
            </select>
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 20px;">
            Guardar Producto
        </button>
    </div>
</form>
@endsection