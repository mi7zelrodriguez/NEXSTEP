@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Pedidos</h1>
</div>

<div class="card-table">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>N° Orden</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ventas as $venta)
                <tr>
                    <td><strong>{{ $venta->numero_pedido }}</strong></td>
                    <td>
                        {{ $venta->snapshot_direccion_envio['cliente_nombre'] ?? 'Invitado' }}<br>
                        <span style="font-size: 12px; color: #999;">
                            {{ $venta->snapshot_direccion_envio['cliente_email'] ?? '' }}
                        </span>
                    </td>
                    <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @php
                            $badgeClass = match($venta->estado) {
                                'pagado', 'completado', 'enviado' => 'bg-success',
                                'pendiente' => 'bg-warning',
                                'cancelado' => 'bg-danger',
                                default => 'bg-dark'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($venta->estado) }}</span>
                    </td>
                    <td style="font-weight: bold;">$ {{ number_format($venta->gran_total, 2) }}</td>
                    <td>
                        <a href="{{ route('admin.ventas.show', $venta->id) }}" class="btn-primary" style="padding: 6px 12px; font-size: 12px;">
                            Ver Detalles
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div style="margin-top: 20px;">
    {{ $ventas->links() }}
</div>
@endsection