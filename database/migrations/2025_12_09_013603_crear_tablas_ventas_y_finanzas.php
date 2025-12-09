<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 9. Métodos de Pago
        Schema::create('metodos_pago', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50); // Tarjeta, PayPal, Yape
            $table->string('codigo', 20)->unique(); // 'stripe', 'paypal', 'transferencia'
            $table->text('instrucciones')->nullable();
            $table->boolean('esta_activo')->default(true);
            $table->timestamps();
        });

        // 10. Cupones
        Schema::create('cupones', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->enum('tipo', ['fijo', 'porcentaje']);
            $table->decimal('valor', 10, 2);
            $table->integer('limite_usos')->nullable();
            $table->integer('usos_actuales')->default(0);
            $table->timestamp('expira_en')->nullable();
            $table->timestamps();
        });

        // 11. Pedidos (Cabecera)
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_pedido', 32)->unique();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            
            // Snapshot de dirección (Guardamos el JSON de la dirección en ese momento)
            // Esto es vital: Si el usuario se muda mañana, el pedido de ayer no debe cambiar.
            $table->json('snapshot_direccion_envio'); 
            
            // Totales Financieros
            $table->decimal('total_items', 10, 2);
            $table->decimal('costo_envio', 10, 2)->default(0);
            $table->decimal('monto_descuento', 10, 2)->default(0);
            $table->decimal('impuestos', 10, 2)->default(0);
            $table->decimal('gran_total', 10, 2);

            // Estados
            // pendiente, procesando, enviado, completado, cancelado
            $table->string('estado', 20)->default('pendiente'); 
            // no_pagado, pagado, reembolsado
            $table->string('estado_pago', 20)->default('no_pagado'); 
            
            $table->text('notas')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 12. Detalles del Pedido (Renglones)
        Schema::create('detalles_pedido', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade');
            // Relacionamos con la variante exacta que compró (Talla 42)
            $table->foreignId('variante_producto_id')->nullable()->constrained('variantes_producto')->nullOnDelete();
            
            // Snapshots del producto (Nombre y SKU al momento de la compra)
            $table->string('snapshot_nombre_producto', 150);
            $table->string('snapshot_sku', 50);
            $table->string('snapshot_talla', 10);
            
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('total_linea', 10, 2); // cantidad * precio
            
            $table->timestamps();
        });

        // 13. Historial de Estados (Auditoría)
        Schema::create('historial_pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade');
            $table->string('estado_anterior', 20)->nullable();
            $table->string('estado_nuevo', 20);
            $table->text('comentario')->nullable(); // Ej: "Pago rechazado por el banco"
            $table->timestamps();
        });

        // 14. Transacciones de Pago (Logs técnicos)
        Schema::create('transacciones_pago', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos');
            $table->foreignId('metodo_pago_id')->constrained('metodos_pago');
            $table->string('referencia_transaccion')->nullable(); // ID de PayPal/Stripe
            $table->decimal('monto', 10, 2);
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado', 'reembolsado']);
            $table->json('respuesta_pasarela')->nullable(); // Log técnico JSON
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transacciones_pago');
        Schema::dropIfExists('historial_pedidos');
        Schema::dropIfExists('detalles_pedido');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('cupones');
        Schema::dropIfExists('metodos_pago');
    }
};