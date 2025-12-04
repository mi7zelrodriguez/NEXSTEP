@extends('layouts.admin')

@section('content')
<div class="admin-header">
    <h1 class="page-title">Gestión de Productos</h1>
    <a href="{{ route('admin.productos.create') }}" class="btn-create">+ Nuevo Producto</a>
</div>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
            <tr>
                <td>
                    <img src="{{ Str::startsWith($producto->imagen, 'http') ? $producto->imagen : asset('img/'.$producto->imagen) }}" 
                         width="50" style="border-radius: 6px; border: 1px solid #eee;">
                </td>
                <td>
                    <strong>{{ $producto->nombre }}</strong>
                </td>
                <td>{{ $producto->categoria->nombre ?? 'N/A' }}</td>
                <td>$ {{ number_format($producto->precio, 2) }}</td>
                <td>
                    @if($producto->stock < 10)
                        <span style="color:#ef4444; font-weight:800;">
                            {{ $producto->stock }}
                        </span>
                    @else
                        <span style="font-weight: 500;">{{ $producto->stock }}</span>
                    @endif
                </td>
                <td>
                    @if($producto->activo)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-danger">Inactivo</span>
                    @endif
                </td>
                <td>
                    <div class="action-buttons-group">
                        <a href="{{ route('admin.productos.edit', $producto->id) }}" class="btn-action btn-edit">
                            Editar
                        </a>
                        
                        <form action="{{ route('admin.productos.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 20px;">
        {{ $productos->links() }}
    </div>
</div>
@endsection