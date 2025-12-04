@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Orden #{{ $venta->numero_pedido }}</h1>
        <span style="color: var(--text-muted);">Realizado el {{ $venta->created_at->format('d/m/Y \a \l\a\s H:i') }}</span>
    </div>
    <a href="{{ route('admin.ventas.index') }}" class="btn-primary" style="background: #e5e7eb; color: #111;">
        ← Volver
    </a>
</div>

<div class="form-grid">
    <div class="form-section">
        <h3 style="margin-bottom: 20px; font-size: 1.2rem;">Items del Pedido</h3>
        <table style="width: 100%;">
            <thead>
                <tr style="background: transparent;">
                    <th style="padding-left:0;">Producto</th>
                    <th>Cant</th>
                    <th>Precio</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->detalles as $detalle)
                <tr>
                    <td style="padding-left:0; display:flex; gap:15px; align-items:center;">
                        <img src="{{ Str::startsWith($detalle->producto->imagen, 'http') ? $detalle->producto->imagen : asset('img/'.$detalle->producto->imagen) }}" 
                             style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                        <div>
                            <strong>{{ $detalle->producto->nombre }}</strong>
                            <div style="font-size: 12px; color: #666;">Talla: {{ $detalle->talla }}</div>
                        </div>
                    </td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>${{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td style="text-align: right;">${{ number_format($detalle->cantidad * $detalle->precio_unitario, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-line">
            <span>Total Pagado</span>
            <span>$ {{ number_format($venta->total, 2) }}</span>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="form-section">
            <h3 style="margin-bottom: 20px; font-size: 1.1rem;">Datos del Cliente</h3>
            <div style="margin-bottom: 15px;">
                <label class="form-label" style="color: #666;">Nombre</label>
                <div>{{ $venta->cliente_nombre }}</div>
            </div>
            <div style="margin-bottom: 15px;">
                <label class="form-label" style="color: #666;">Contacto</label>
                <div>{{ $venta->cliente_email }}</div>
                <div>{{ $venta->cliente_telefono }}</div>
            </div>
            <div>
                <label class="form-label" style="color: #666;">Envío a</label>
                <div>{{ $venta->cliente_direccion }}</div>
                <div>{{ $venta->cliente_ciudad }}, {{ $venta->cliente_codigo_postal }}</div>
            </div>
        </div>

        <div class="form-section">
            <h3 style="margin-bottom: 20px; font-size: 1.1rem;">Gestión del Estado</h3>
            <form action="{{ route('admin.ventas.update', $venta->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="form-label">Estado Actual</label>
                    <select name="estado" class="form-control">
                        <option value="pendiente" {{ $venta->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="pagado" {{ $venta->estado == 'pagado' ? 'selected' : '' }}>Pagado</option>
                        <option value="enviado" {{ $venta->estado == 'enviado' ? 'selected' : '' }}>Enviado</option>
                        <option value="cancelado" {{ $venta->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Actualizar Estado</button>
            </form>
        </div>
    </div>
</div>
@endsection