<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;
use App\Models\Usuario;
use App\Models\Marca;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\VarianteProducto;
use App\Models\ImagenProducto;
use App\Models\MetodoPago;
use Illuminate\Support\Facades\Hash;

class DatosMaestrosSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles y Usuarios
        $rolAdmin = Rol::firstOrCreate(['nombre' => 'admin'], ['etiqueta' => 'Administrador']);
        $rolCliente = Rol::firstOrCreate(['nombre' => 'cliente'], ['etiqueta' => 'Cliente']);

        Usuario::create([
            'nombre' => 'Super Admin',
            'email' => 'admin@nexstep.com',
            'password' => Hash::make('admin123'),
            'rol_id' => $rolAdmin->id,
            'telefono' => '999000999',
            'esta_activo' => true
        ]);

        Usuario::create([
            'nombre' => 'Cliente Demo',
            'email' => 'cliente@demo.com',
            'password' => Hash::make('cliente123'),
            'rol_id' => $rolCliente->id,
            'telefono' => '988777666',
            'esta_activo' => true
        ]);

        // 2. Marcas y Categorías
        $nike = Marca::create(['nombre' => 'Nike', 'slug' => 'nike']);
        $adidas = Marca::create(['nombre' => 'Adidas', 'slug' => 'adidas']);
        
        $catRunning = Categoria::create(['nombre' => 'Running', 'slug' => 'running', 'descripcion' => 'Para correr']);
        $catUrbana = Categoria::create(['nombre' => 'Urbana', 'slug' => 'urbana', 'descripcion' => 'Estilo diario']);

        // 3. Métodos de Pago
        MetodoPago::create(['nombre' => 'Tarjeta Crédito', 'codigo' => 'tarjeta', 'instrucciones' => 'Procesado seguro via Stripe', 'esta_activo' => true]);
        MetodoPago::create(['nombre' => 'PayPal', 'codigo' => 'paypal', 'instrucciones' => 'Paga con tu saldo PayPal', 'esta_activo' => true]);
        MetodoPago::create(['nombre' => 'Transferencia', 'codigo' => 'transferencia', 'instrucciones' => 'BCP: 191-123456-0-99', 'esta_activo' => true]);

        // 4. Productos de Ejemplo (Con variantes y fotos)
        
        // Producto 1: Nike Air Zoom
        $p1 = Producto::create([
            'marca_id' => $nike->id,
            'categoria_id' => $catRunning->id,
            'nombre' => 'Nike Air Zoom Pegasus',
            'slug' => 'nike-air-zoom-pegasus',
            'descripcion' => 'La zapatilla alada vuelve con una pisada más elástica.',
            'precio_base' => 120.00,
            'esta_activo' => true,
            'es_destacado' => true
        ]);
        
        // Imágenes P1 (Usamos URLs externas para probar rápido)
        ImagenProducto::create(['producto_id' => $p1->id, 'ruta_imagen' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600', 'es_principal' => true]);
        
        // Variantes P1
        VarianteProducto::create(['producto_id' => $p1->id, 'sku' => 'NK-PEG-38', 'talla' => '38', 'stock_cantidad' => 10]);
        VarianteProducto::create(['producto_id' => $p1->id, 'sku' => 'NK-PEG-40', 'talla' => '40', 'stock_cantidad' => 15]);
        VarianteProducto::create(['producto_id' => $p1->id, 'sku' => 'NK-PEG-42', 'talla' => '42', 'stock_cantidad' => 5]);

        // Producto 2: Adidas Forum
        $p2 = Producto::create([
            'marca_id' => $adidas->id,
            'categoria_id' => $catUrbana->id,
            'nombre' => 'Adidas Forum Low',
            'slug' => 'adidas-forum-low',
            'descripcion' => 'Más que una zapatilla, es una declaración de estilo.',
            'precio_base' => 110.00,
            'esta_activo' => true,
            'es_destacado' => true
        ]);

        ImagenProducto::create(['producto_id' => $p2->id, 'ruta_imagen' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600', 'es_principal' => true]);
        
        VarianteProducto::create(['producto_id' => $p2->id, 'sku' => 'AD-FOR-40', 'talla' => '40', 'stock_cantidad' => 20]);
        VarianteProducto::create(['producto_id' => $p2->id, 'sku' => 'AD-FOR-42', 'talla' => '42', 'stock_cantidad' => 0]); // Agotado para probar validación
    }
}