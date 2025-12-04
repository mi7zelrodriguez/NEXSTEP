<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatosInicialesSeeder extends Seeder
{
    public function run()
    {
        DB::table('categorias')->insertOrIgnore([
            ['id' => 1, 'nombre' => 'Running'],
            ['id' => 2, 'nombre' => 'Urbana'],
        ]);

        DB::table('metodos_pago')->insertOrIgnore([
            [
                'id' => 1, 
                'nombre' => 'Tarjeta Crédito', 
                'descripcion' => 'Visa, Mastercard, American Express', 
                'icono' => '💳', 
                'activo' => 1
            ],
            [
                'id' => 2, 
                'nombre' => 'Transferencia', 
                'descripcion' => 'Pago seguro con tu cuenta bancaria', 
                'icono' => '🏦', 
                'activo' => 1
            ],
            [
                'id' => 3, 
                'nombre' => 'PayPal', 
                'descripcion' => 'Pago seguro con tu cuenta PayPal', 
                'icono' => '🅿️', 
                'activo' => 1
            ]
        ]);

        // 3. Insertar Productos (Mezcla de INSERT iniciales y UPDATES posteriores) [cite: 27, 36, 37, 38]
        $productos = [
            [
                'id' => 1,
                'categoria_id' => 1,
                'nombre' => 'Nike Air Zoom',
                'descripcion' => 'Zapatillas de alta calidad Nike Air Zoom. Diseño innovador y comodidad superior.',
                'precio' => 120.00,
                'stock' => 50,
                'imagen' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600',
                'activo' => 1
            ],
            [
                'id' => 2,
                'categoria_id' => 2,
                'nombre' => 'Adidas Forum Low',
                'descripcion' => 'Zapatillas de alta calidad Adidas Forum Low. Diseño innovador y comodidad superior.',
                'precio' => 110.00,
                'stock' => 80,
                'imagen' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600',
                'activo' => 1
            ],
            [
                'categoria_id' => 1,
                'nombre' => 'Nike React Infinity Run',
                'descripcion' => 'Diseñadas para reducir lesiones. Perfectas para largas distancias con máxima amortiguación.',
                'precio' => 169.99,
                'stock' => 25,
                'imagen' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600',
                'activo' => 1
            ],
            [
                'categoria_id' => 1,
                'nombre' => 'Adidas Ultraboost 22',
                'descripcion' => 'Energía infinita con tecnología BOOST. Ideales para runners que buscan performance.',
                'precio' => 189.99,
                'stock' => 18,
                'imagen' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=600',
                'activo' => 1
            ],
            [
                'categoria_id' => 2,
                'nombre' => 'Converse Chuck 70',
                'descripcion' => 'Estilo vintage reinventado. Perfecto para looks casuales con actitud.',
                'precio' => 84.99,
                'stock' => 45,
                'imagen' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600',
                'activo' => 1
            ],
            [
                'categoria_id' => 2,
                'nombre' => 'Vans Old Skool',
                'descripcion' => 'El clásico skate redefinido. Durabilidad y estilo urbano garantizado.',
                'precio' => 74.99,
                'stock' => 38,
                'imagen' => 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=600',
                'activo' => 1
            ]
        ];

        foreach ($productos as $prod) {
            DB::table('productos')->upsert($prod, ['id'], ['nombre', 'descripcion', 'precio', 'stock', 'imagen', 'activo']);
        }
    }
}