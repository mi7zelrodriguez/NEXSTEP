<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->integer('stock')->default(100);
            $table->string('imagen', 255)->nullable();
            $table->boolean('activo')->default(true);
            
            $table->timestamps();

            $table->index('activo');
        });
    }

    public function down()
    {
        Schema::dropIfExists('productos');
    }
};