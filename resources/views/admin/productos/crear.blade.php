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
            <input type="text" name="nombre" class="form-control" required placeholder="Ej. Nike Air Max">
        </div>

        <div class="form-group">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" placeholder="Detalles del producto..."></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Precio ($)</label>
                <input type="number" step="0.01" name="precio" class="form-control" required placeholder="0.00">
            </div>
            <div class="form-group">
                <label class="form-label">Stock Inicial</label>
                <input type="number" name="stock" class="form-control" required placeholder="0">
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-group">
            <label class="form-label">Categoría</label>
            <select name="categoria_id" class="form-control" required>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Imagen Principal</label>
            <div class="image-preview-box">
                <span>📷 Vista Previa</span>
                </div>
            <input type="file" name="imagen" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label class="form-label">Estado</label>
            <select name="activo" class="form-control">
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