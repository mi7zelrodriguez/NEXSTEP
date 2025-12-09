<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Roles (Administrador, Cliente, Soporte)
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->unique(); // 'admin', 'cliente'
            $table->string('etiqueta', 100); // 'Administrador del Sistema'
            $table->timestamps();
        });

        // 2. Usuarios (Base de autenticación)
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rol_id')->constrained('roles'); 
            $table->string('nombre');
            $table->string('email')->unique();
            $table->timestamp('email_verificado_en')->nullable();
            $table->string('password');
            $table->string('telefono', 20)->nullable();
            $table->boolean('esta_activo')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // 3. Direcciones de Usuario (1 Usuario -> N Direcciones)
        Schema::create('direcciones_usuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->string('alias', 50)->nullable(); // 'Casa', 'Oficina'
            $table->string('nombre_destinatario', 100);
            $table->string('direccion_linea_1');
            $table->string('direccion_linea_2')->nullable();
            $table->string('ciudad', 100);
            $table->string('provincia', 100)->nullable(); // o Estado/Región
            $table->string('codigo_postal', 20);
            $table->string('codigo_pais', 2)->default('PE');
            $table->boolean('es_envio_predeterminado')->default(false);
            $table->boolean('es_facturacion_predeterminada')->default(false);
            $table->timestamps();
            $table->softDeletes(); // Papelera de reciclaje para direcciones
        });

        // Tablas de sistema Laravel (Necesarias para sesiones y reset pass)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index(); // Laravel busca user_id por defecto, lo mapearemos luego
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('direcciones_usuario');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('roles');
    }
};