<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('numero_pedido', 50)->unique()->nullable(); // Agregado 
            
            // Datos del cliente
            $table->string('cliente_nombre', 100)->nullable();
            $table->string('cliente_email', 100)->nullable();
            $table->string('cliente_telefono', 20)->nullable(); // 
            $table->text('cliente_direccion')->nullable();      // 
            $table->string('cliente_ciudad', 100)->nullable();  // 
            $table->string('cliente_codigo_postal', 10)->nullable(); // 

            $table->dateTime('fecha')->useCurrent();
            
            // Totales
            $table->decimal('subtotal', 10, 2)->nullable(); // 
            $table->decimal('envio', 10, 2)->default(0);    // 
            $table->decimal('total', 10, 2);

            // Relación Pago
            $table->foreignId('metodo_pago_id')->nullable()->constrained('metodos_pago');
            
            // Estado
            $table->enum('estado', ['pendiente', 'pagado'])->default('pendiente');
            
            $table->timestamps();

            // Índices 
            $table->index('numero_pedido');
            $table->index('estado');
        });
    }

    public function down()
    {
        Schema::dropIfExists('ventas');
    }
};