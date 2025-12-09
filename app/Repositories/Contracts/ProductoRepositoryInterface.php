<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;
use App\Models\Producto;

interface ProductoRepositoryInterface
{
    public function obtenerTodos(): Collection;
    public function obtenerDestacados(int $limite = 5): Collection;
    public function buscarPorSlug(string $slug): ?Producto;
    public function buscarPorTermino(string $termino): Collection;
    public function filtrarPorCategoria(string $slugCategoria): Collection;
}