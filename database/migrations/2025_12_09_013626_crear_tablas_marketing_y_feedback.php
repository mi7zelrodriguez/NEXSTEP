<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 15. Lista de Deseos (Wishlist)
        Schema::create('listas_deseos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['usuario_id', 'producto_id']);
        });

        // 16. Reseñas de Productos
        Schema::create('resenas_producto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->tinyInteger('calificacion')->unsigned(); // 1 a 5 estrellas
            $table->text('comentario')->nullable();
            $table->boolean('esta_aprobado')->default(false); // Requiere moderación
            $table->timestamps();
        });
        
        // 17. Historial de Inventario (Auditoría de Stock)
        Schema::create('historial_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variante_producto_id')->constrained('variantes_producto');
            $table->integer('cambio_cantidad'); // +10 (reposición) o -1 (venta)
            $table->string('motivo'); // 'Pedido #123', 'Reposición Manual', 'Producto Dañado'
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios'); // Quién hizo el cambio
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_inventario');
        Schema::dropIfExists('resenas_producto');
        Schema::dropIfExists('listas_deseos');
    }
};