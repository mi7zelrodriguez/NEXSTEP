<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('metodos_pago', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50); // 'Tarjeta', 'PayPal', 'Yape'
            $table->text('descripcion')->nullable(); // Agregado segun linea 28
            $table->string('icono', 50)->nullable(); // Agregado segun linea 28
            $table->boolean('activo')->default(true); // TINYINT(1)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('metodos_pago');
    }
};