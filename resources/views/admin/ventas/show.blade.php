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
                    <th>Precio Unit.</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->detalles as $detalle)
                <tr>
                    <td style="padding-left:0;">
                        <strong>{{ $detalle->snapshot_nombre_producto }}</strong>
                        <div style="font-size: 12px; color: #666;">
                            SKU: {{ $detalle->snapshot_sku }} | Talla: {{ $detalle->snapshot_talla }}
                        </div>
                    </td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>${{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td style="text-align: right;">${{ number_format($detalle->total_linea, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-line">
            <div style="display:flex; justify-content:space-between; margin-bottom:5px; font-size:0.9rem; font-weight:normal;">
                <span>Subtotal</span><span>$ {{ number_format($venta->total_items, 2) }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:5px; font-size:0.9rem; font-weight:normal;">
                <span>Envío</span><span>$ {{ number_format($venta->costo_envio, 2) }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:5px; font-size:0.9rem; font-weight:normal;">
                <span>Impuestos</span><span>$ {{ number_format($venta->impuestos, 2) }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:15px; font-size:1.2rem; font-weight:800; border-top:1px solid #eee; padding-top:10px;">
                <span>Total Pagado</span><span>$ {{ number_format($venta->gran_total, 2) }}</span>
            </div>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="form-section">
            <h3 style="margin-bottom: 20px; font-size: 1.1rem;">Datos del Cliente</h3>
            @php $cliente = $venta->snapshot_direccion_envio; @endphp
            
            <div style="margin-bottom: 15px;">
                <label class="form-label" style="color: #666;">Nombre</label>
                <div>{{ $cliente['cliente_nombre'] ?? 'N/A' }}</div>
            </div>
            <div style="margin-bottom: 15px;">
                <label class="form-label" style="color: #666;">Contacto</label>
                <div>{{ $cliente['cliente_email'] ?? 'N/A' }}</div>
                <div>{{ $cliente['cliente_telefono'] ?? 'N/A' }}</div>
            </div>
            <div>
                <label class="form-label" style="color: #666;">Envío a</label>
                <div>{{ $cliente['cliente_direccion'] ?? '' }}</div>
                <div>{{ $cliente['cliente_ciudad'] ?? '' }}, {{ $cliente['cliente_codigo_postal'] ?? '' }}</div>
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