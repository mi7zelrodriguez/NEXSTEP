@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Gestión de Productos</h1>
    <a href="{{ route('admin.productos.create') }}" class="btn-primary">+ Nuevo Producto</a>
</div>

<div class="card-table">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio Base</th>
                    <th>Stock Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $producto)
                <tr>
                    <td>
                        <img src="{{ $producto->imagen_principal }}" width="50" style="border-radius:6px; border:1px solid #eee;">
                    </td>
                    <td>
                        <strong>{{ $producto->nombre }}</strong><br>
                        <small style="color:#666">{{ $producto->marca->nombre ?? '' }}</small>
                    </td>
                    <td>{{ $producto->categoria->nombre ?? 'N/A' }}</td>
                    <td>$ {{ number_format($producto->precio_base, 2) }}</td>
                    <td>
                        @php $stock = $producto->variantes->sum('stock_cantidad'); @endphp
                        @if($stock < 5)
                            <span style="font-weight:bold; color: red;">{{ $stock }}</span>
                        @else
                            <span style="font-weight:bold; color: green;">{{ $stock }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $producto->esta_activo ? 'bg-success' : 'bg-dark' }}">
                            {{ $producto->esta_activo ? 'Activo' : 'Borrador' }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons-group">
                            <a href="{{ route('admin.productos.edit', $producto->id) }}" class="btn-action btn-edit">Editar</a>
                            <form action="{{ route('admin.productos.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Archivar producto?');" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">Borrar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top: 20px;">
    {{ $productos->links() }}
</div>
@endsection
