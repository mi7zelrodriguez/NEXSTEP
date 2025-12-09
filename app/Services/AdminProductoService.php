<?php

namespace App\Services;

use App\Models\Producto;
use App\Models\ImagenProducto;
use App\Models\VarianteProducto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AdminProductoService
{
    public function crearProducto(array $datos, ?UploadedFile $imagen): Producto
    {
        return DB::transaction(function () use ($datos, $imagen) {
            $datos['slug'] = Str::slug($datos['nombre']) . '-' . Str::random(4);
            
            $producto = Producto::create($datos);

            // Crear variante por defecto (Talla Única) si no se especifica sistema de tallas
            // Esto es vital para que funcione el sistema de stock
            VarianteProducto::create([
                'producto_id' => $producto->id,
                'sku' => 'SKU-' . strtoupper(Str::random(8)),
                'talla' => 'STD', // Standard
                'stock_cantidad' => $datos['stock_inicial'] ?? 0
            ]);

            if ($imagen) {
                $this->subirImagen($producto, $imagen, true);
            }

            return $producto;
        });
    }

    public function actualizarProducto(Producto $producto, array $datos, ?UploadedFile $imagen): void
    {
        DB::transaction(function () use ($producto, $datos, $imagen) {
            if (isset($datos['nombre']) && $datos['nombre'] !== $producto->nombre) {
                $datos['slug'] = Str::slug($datos['nombre']) . '-' . Str::random(4);
            }
            
            $producto->update($datos);

            // Actualizar stock de variante principal (Simplificación para admin básico)
            $variante = $producto->variantes()->first();
            if ($variante && isset($datos['stock_inicial'])) {
                $variante->update(['stock_cantidad' => $datos['stock_inicial']]);
            }

            if ($imagen) {
                // Opcional: Eliminar anterior
                $this->subirImagen($producto, $imagen, true);
            }
        });
    }

    private function subirImagen(Producto $producto, UploadedFile $archivo, bool $esPrincipal): void
    {
        $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
        $archivo->move(public_path('img/productos'), $nombreArchivo); // Guardamos en public/img/productos

        // Si es principal, desactivar otras principales
        if ($esPrincipal) {
            $producto->imagenes()->update(['es_principal' => false]);
        }

        ImagenProducto::create([
            'producto_id' => $producto->id,
            'ruta_imagen' => 'productos/' . $nombreArchivo,
            'es_principal' => $esPrincipal
        ]);
    }
}