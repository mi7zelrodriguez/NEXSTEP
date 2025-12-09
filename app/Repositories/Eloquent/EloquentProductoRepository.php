<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\ProductoRepositoryInterface;
use App\Models\Producto;
use Illuminate\Support\Collection;

class EloquentProductoRepository implements ProductoRepositoryInterface
{
    public function obtenerTodos(): Collection
    {
        return Producto::with(['categoria', 'marca', 'imagenes'])
            ->where('esta_activo', true)
            ->get();
    }

    public function obtenerDestacados(int $limite = 5): Collection
    {
        return Producto::with(['imagenes', 'variantes'])
            ->where('esta_activo', true)
            ->where('es_destacado', true)
            ->take($limite)
            ->get();
    }

    public function buscarPorSlug(string $slug): ?Producto
    {
        return Producto::with(['variantes', 'imagenes', 'categoria'])
            ->where('slug', $slug)
            ->where('esta_activo', true)
            ->firstOrFail();
    }

    public function buscarPorTermino(string $termino): Collection
    {
        return Producto::where('nombre', 'LIKE', "%{$termino}%")
            ->orWhere('descripcion', 'LIKE', "%{$termino}%")
            ->where('esta_activo', true)
            ->get();
    }

    public function filtrarPorCategoria(string $slugCategoria): Collection
    {
        return Producto::whereHas('categoria', function($q) use ($slugCategoria) {
            $q->where('slug', $slugCategoria);
        })->where('esta_activo', true)->get();
    }
}