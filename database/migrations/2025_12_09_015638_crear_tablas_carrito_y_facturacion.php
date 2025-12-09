<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 18. Carritos (Persistencia entre dispositivos)
        Schema::create('carritos', function (Blueprint $table) {
            $table->uuid('id')->primary(); // <--- Es UUID (String)
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->string('token_sesion', 100)->nullable()->index();
            $table->timestamps();
        });

        // 19. Items del Carrito
        Schema::create('items_carrito', function (Blueprint $table) {
            $table->id();
            
            // CORRECCIÓN AQUÍ: Usamos foreignUuid en lugar de foreignId
            $table->foreignUuid('carrito_id')->constrained('carritos')->onDelete('cascade');
            
            $table->foreignId('variante_producto_id')->constrained('variantes_producto')->onDelete('cascade');
            $table->integer('cantidad');
            $table->timestamps();
        });

        // 20. Comprobantes (Facturación / Boleta)
        Schema::create('comprobantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade');
            $table->string('tipo', 20); // 'boleta', 'factura', 'nota_credito'
            $table->string('serie', 10); // F001
            $table->string('correlativo', 20); // 00001234
            $table->string('ruc_receptor', 20)->nullable();
            $table->string('razon_social_receptor')->nullable();
            $table->string('ruta_pdf')->nullable();
            $table->string('ruta_xml')->nullable();
            $table->json('respuesta_sunat')->nullable();
            $table->decimal('total_gravado', 10, 2);
            $table->decimal('total_igv', 10, 2);
            $table->decimal('total_final', 10, 2);
            $table->timestamp('emitido_en')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobantes');
        Schema::dropIfExists('items_carrito');
        Schema::dropIfExists('carritos');
    }
};