@extends('layouts.app')

<style>
/* Estilos embebidos específicos para reporte */
.confirmacion-container { min-height: 80vh; background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); padding: 80px 40px; }
.confirmacion-wrapper { max-width: 900px; margin: 0 auto; }
.confirmacion-header { text-align: center; margin-bottom: 60px; }
.success-icon { width: 100px; height: 100px; background: #00c851; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 60px; margin: 0 auto 30px; }
.confirmacion-title { font-size: 42px; font-weight: 900; margin-bottom: 15px; }
.pedido-numero { background: white; padding: 40px; border-radius: 16px; text-align: center; margin-bottom: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
.numero-value { font-size: 32px; font-weight: 900; font-family: 'Courier New', monospace; }
.confirmacion-detalles { background: white; padding: 40px; border-radius: 16px; margin-bottom: 40px; }
.producto-item-conf { display: flex; justify-content: space-between; padding: 15px; background: #f9f9f9; border-radius: 8px; margin-bottom: 10px; }
.totales-box { border-top: 2px solid #f0f0f0; padding-top: 20px; margin-top: 20px; }
.total-final { font-size: 24px; font-weight: 900; border-top: 2px solid #000; margin-top: 10px; padding-top: 20px; display: flex; justify-content: space-between; }
</style>

@section('content')
<div class="confirmacion-container">
    <div class="confirmacion-wrapper">
        <div class="confirmacion-header">
            <div class="success-icon">✓</div>
            <h1 class="confirmacion-title">¡Pedido Confirmado!</h1>
            <p>Tu pedido ha sido procesado exitosamente</p>
        </div>

        <div class="pedido-numero">
            <div class="numero-label" style="color:#666; font-weight:600; text-transform:uppercase; margin-bottom:15px;">Número de Pedido</div>
            <div class="numero-value">{{ $pedido->numero_pedido }}</div>
            <p style="color:#666; margin-top:10px;">Hemos enviado un correo a <strong>{{ $pedido->usuario->email ?? 'tu correo' }}</strong></p>
        </div>

        <div class="confirmacion-detalles">
            <h2 style="font-size:28px; font-weight:900; margin-bottom:30px;">Resumen</h2>
            
            <div class="productos-lista">
                @foreach($pedido->detalles as $detalle)
                <div class="producto-item-conf">
                    <div>
                        <div style="font-weight:600;">{{ $detalle->snapshot_nombre_producto }}</div>
                        <div style="font-size:13px; color:#666;">
                            Cant: {{ $detalle->cantidad }} | Talla: {{ $detalle->snapshot_talla }} | SKU: {{ $detalle->snapshot_sku }}
                        </div>
                    </div>
                    <div style="font-weight:700;">
                        $ {{ number_format($detalle->total_linea, 2) }}
                    </div>
                </div>
                @endforeach
            </div>

            <div class="totales-box">
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span>Subtotal Items</span>
                    <span>$ {{ number_format($pedido->total_items, 2) }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span>Envío</span>
                    <span>{{ $pedido->costo_envio > 0 ? '$ '.number_format($pedido->costo_envio, 2) : 'GRATIS' }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span>Impuestos</span>
                    <span>$ {{ number_format($pedido->impuestos, 2) }}</span>
                </div>
                <div class="total-final">
                    <span>Total Pagado</span>
                    <span>$ {{ number_format($pedido->gran_total, 2) }}</span>
                </div>
            </div>
        </div>

        <div style="text-align:center;">
            <a href="{{ route('home') }}" class="btn-black" style="padding: 15px 40px; text-decoration:none;">Volver al Inicio</a>
        </div>
    </div>
</div>
@endsection