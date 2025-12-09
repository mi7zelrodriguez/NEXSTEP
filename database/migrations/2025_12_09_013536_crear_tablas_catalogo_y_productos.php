<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 4. Marcas (Nike, Adidas)
        Schema::create('marcas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->unique();
            $table->string('slug', 60)->unique();
            $table->string('ruta_logo')->nullable();
            $table->timestamps();
        });

        // 5. Categorías (Jerárquicas si se desea)
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('padre_id')->nullable()->constrained('categorias')->nullOnDelete();
            $table->string('nombre', 50);
            $table->string('slug', 60)->unique();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        // 6. Productos (Entidad Padre - Información General)
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marca_id')->nullable()->constrained('marcas')->nullOnDelete();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            $table->string('nombre', 150);
            $table->string('slug', 160)->unique(); // URL amigable: nike-air-max-90
            $table->text('descripcion');
            $table->decimal('precio_base', 10, 2);
            $table->boolean('esta_activo')->default(true);
            $table->boolean('es_destacado')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        // 7. Variantes de Producto (SKUs - Aquí vive el Stock real por Talla)
        Schema::create('variantes_producto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->string('sku', 50)->unique(); // Código único: NK-AIR-BL-42
            $table->string('talla', 10); // 42, 43, 9.5 US
            $table->string('color', 30)->nullable();
            $table->decimal('modificador_precio', 10, 2)->default(0); // Por si una talla especial cuesta más
            $table->integer('stock_cantidad')->default(0);
            $table->timestamps();
            
            // Evitar duplicados de talla/color en un mismo producto
            $table->unique(['producto_id', 'talla', 'color']);
        });

        // 8. Imágenes del Producto
        Schema::create('imagenes_producto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->string('ruta_imagen'); // URL externa o path local
            $table->boolean('es_principal')->default(false); // Foto de portada
            $table->integer('orden')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagenes_producto');
        Schema::dropIfExists('variantes_producto');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('categorias');
        Schema::dropIfExists('marcas');
    }
};